<?php

namespace App\Service;

use App\Entity\ReferralReward;
use App\Entity\User;
use App\Entity\WalletTransaction;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;
use RuntimeException;

class ReferralRewardService
{
    private const REFERRAL_PERCENTAGE = '15.00';

    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Attribue 15 % au parrain lors de la première
     * récompense virtuelle éligible du filleul.
     */
    public function rewardFirstEligibleWin(
        User $referred,
        string $eligibleCredits,
        string $sourceKey
    ): ?ReferralReward {

        if (
            !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $eligibleCredits)
            || bccomp($eligibleCredits, '0', 2) <= 0
        ) {
            throw new InvalidArgumentException(
                'Le montant des crédits éligibles est invalide.'
            );
        }

        if ($sourceKey === '' || strlen($sourceKey) > 100) {
            throw new InvalidArgumentException(
                'La clé de référence est invalide.'
            );
        }

        $connection = $this->entityManager->getConnection();

        $connection->beginTransaction();

        try {
            // Verrouiller le filleul.
            $this->entityManager->lock(
                $referred,
                LockMode::PESSIMISTIC_WRITE
            );

            $this->entityManager->refresh($referred);

            $referrer = $referred->getReferedBy();

            if ($referrer === null) {
                $connection->commit();
                return null;
            }

            // Verrouiller également le portefeuille du parrain.
            $this->entityManager->lock(
                $referrer,
                LockMode::PESSIMISTIC_WRITE
            );

            $this->entityManager->refresh($referrer);

            // Une seule récompense par filleul.
            $existingReward = $this->entityManager
                ->getRepository(ReferralReward::class)
                ->findOneBy([
                    'referred' => $referred,
                ]);

            if ($existingReward !== null) {
                $connection->commit();
                return null;
            }

            // Calcul précis en centimes, sans calcul flottant.
            $eligibleCents = $this->toCents($eligibleCredits);

            $rewardCents = bcdiv(
                bcadd(
                    bcmul($eligibleCents, '15', 0),
                    '50',
                    0
                ),
                '100',
                0
            );

            if (bccomp($rewardCents, '0', 0) <= 0) {
                $connection->commit();
                return null;
            }

            $rewardCredits = $this->fromCents($rewardCents);

            // Récupérer le solde avant attribution.
            $balanceBefore = $referrer->getBalance();

            if (
                $balanceBefore === null
                || !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $balanceBefore)
            ) {
                throw new RuntimeException(
                    'Le solde du parrain est invalide.'
                );
            }

            // Calculer le nouveau solde.
            $balanceAfter = bcadd(
                $balanceBefore,
                $rewardCredits,
                2
            );

            if (bccomp($balanceAfter, '9999999999.99', 2) > 0) {
                throw new RuntimeException(
                    'Le solde maximum autorisé serait dépassé.'
                );
            }

            // Créer la récompense de parrainage.
            $reward = new ReferralReward();

            $reward->setEligibleCredits(
                number_format((float) $eligibleCredits, 2, '.', '')
            );

            $reward->setPercentage(self::REFERRAL_PERCENTAGE);
            $reward->setRewardCredits($rewardCredits);
            $reward->setSourceKey($sourceKey);
            $reward->setCreatedAt(new \DateTimeImmutable());
            $reward->setReferrer($referrer);
            $reward->setReferred($referred);

            // Mettre à jour le solde virtuel.
            $referrer->setBalance($balanceAfter);

            // Enregistrer le mouvement dans le portefeuille.
            $transaction = new WalletTransaction();

            $transaction->setType('referral_bonus');
            $transaction->setAmount($rewardCredits);
            $transaction->setBalanceBefore($balanceBefore);
            $transaction->setBalanceAfter($balanceAfter);

            $transaction->setDescription(
                'Bonus de parrainage de 15 %'
            );

            $transaction->setReferenceKey($sourceKey);
            $transaction->setCreatedAt(new \DateTimeImmutable());
            $transaction->setUser($referrer);

            // Enregistrer les deux historiques.
            $this->entityManager->persist($reward);
            $this->entityManager->persist($transaction);

            $this->entityManager->flush();

            $connection->commit();

            return $reward;

        } catch (\Throwable $exception) {
            if ($connection->isTransactionActive()) {
                $connection->rollBack();
            }

            // Réinitialiser l'EntityManager après un échec.
            $this->entityManager->clear();

            throw $exception;
        }
    }

    /**
     * Convertit un montant décimal en centimes.
     */
    private function toCents(string $amount): string
    {
        $parts = explode('.', $amount, 2);

        $euros = $parts[0];
        $cents = str_pad($parts[1] ?? '', 2, '0');

        return ltrim($euros . $cents, '0') ?: '0';
    }

    /**
     * Convertit les centimes en montant décimal.
     */
    private function fromCents(string $cents): string
    {
        $cents = str_pad($cents, 3, '0', STR_PAD_LEFT);

        return substr($cents, 0, -2)
            . '.'
            . substr($cents, -2);
    }
}
