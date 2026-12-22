<?php

namespace App\Service;

use App\Entity\User;
use App\Entity\WalletTransaction;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;
use RuntimeException;

class LuckySlotsService
{
    // Probabilité de victoire : 60 %
    private const WIN_CHANCE = 60;

    private const SYMBOLS = [
        '🍒',
        '🍋',
        '🍊',
        '🔔',
        '💎',
        '7️⃣',
    ];

    private const ALLOWED_BETS = [10, 20, 50, 100];

    private const MULTIPLIERS = [
        '🍒' => 3,
        '🍋' => 4,
        '🍊' => 5,
        '🔔' => 8,
        '💎' => 15,
        '7️⃣' => 30,
    ];

    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function spin(User $user, int $bet): array
    {
        if (!in_array($bet, self::ALLOWED_BETS, true)) {
            throw new InvalidArgumentException(
                'Mise invalide. Choisissez 10, 20, 50 ou 100 crédits.'
            );
        }

        $connection = $this->entityManager->getConnection();
        $connection->beginTransaction();

        try {
            // Verrouiller le compte pendant la partie.
            $lockedUser = $this->entityManager
                ->createQuery(
                    'SELECT u FROM App\Entity\User u WHERE u.id = :id'
                )
                ->setParameter('id', $user->getId())
                ->setLockMode(LockMode::PESSIMISTIC_WRITE)
                ->getOneOrNullResult();

            if (!$lockedUser instanceof User) {
                throw new RuntimeException('Joueur introuvable.');
            }

            $balanceBefore = $lockedUser->getBalance() ?? '0.00';

            // Vérifier le solde.
            if (bccomp($balanceBefore, (string) $bet, 2) < 0) {
                throw new InvalidArgumentException(
                    'Solde insuffisant pour cette mise.'
                );
            }

            // Débiter la mise.
            $balanceAfterBet = bcsub(
                $balanceBefore,
                (string) $bet,
                2
            );

            $lockedUser->setBalance($balanceAfterBet);

            $this->recordTransaction(
                $lockedUser,
                'bet',
                (string) $bet,
                $balanceBefore,
                $balanceAfterBet,
                'Mise Lucky Slots',
                'lucky_slots_bet'
            );

            // Tirage de la victoire : 60 chances sur 100.
            $win = random_int(1, 10000)
                <= self::WIN_CHANCE * 100;

            // Générer les symboles selon le résultat.
            if ($win) {
                // Trois symboles identiques en cas de victoire.
                $symbol = self::SYMBOLS[
                    random_int(0, count(self::SYMBOLS) - 1)
                ];

                $symbols = [$symbol, $symbol, $symbol];
            } else {
                // Trois symboles non identiques en cas de défaite.
                $first = random_int(0, count(self::SYMBOLS) - 1);
                $second = random_int(0, count(self::SYMBOLS) - 1);
                $third = random_int(0, count(self::SYMBOLS) - 1);

                // Empêcher une combinaison gagnante.
                if ($first === $second && $second === $third) {
                    $third = ($third + 1) % count(self::SYMBOLS);
                }

                $symbols = [
                    self::SYMBOLS[$first],
                    self::SYMBOLS[$second],
                    self::SYMBOLS[$third],
                ];
            }

            // Calculer le gain.
            $payout = '0.00';
            $multiplier = 0;

            if ($win) {
                $multiplier = self::MULTIPLIERS[$symbols[0]];

                $payout = bcmul(
                    (string) $bet,
                    (string) $multiplier,
                    2
                );
            }

            // Calculer le nouveau solde.
            $balanceAfterGame = bcadd(
                $balanceAfterBet,
                $payout,
                2
            );

            // Créditer le gain.
            if ($win) {
                $lockedUser->setBalance($balanceAfterGame);

                $this->recordTransaction(
                    $lockedUser,
                    'win',
                    $payout,
                    $balanceAfterBet,
                    $balanceAfterGame,
                    'Gain Lucky Slots',
                    'lucky_slots_win'
                );
            }

            $this->entityManager->flush();
            $connection->commit();

            return [
                'success' => true,
                'symbols' => $symbols,
                'bet' => $bet,
                'payout' => $payout,
                'multiplier' => $multiplier,
                'balance' => $balanceAfterGame,
                'currency' => $lockedUser->getCurrency(),
                'win' => $win,
            ];

        } catch (\Throwable $exception) {
            if ($connection->isTransactionActive()) {
                $connection->rollBack();
            }

            throw $exception;
        }
    }

    private function recordTransaction(
        User $user,
        string $type,
        string $amount,
        string $balanceBefore,
        string $balanceAfter,
        string $description,
        string $referenceKey
    ): void {
        $transaction = new WalletTransaction();

        $transaction
            ->setUser($user)
            ->setType($type)
            ->setAmount($amount)
            ->setBalanceBefore($balanceBefore)
            ->setBalanceAfter($balanceAfter)
            ->setDescription($description)
            ->setReferenceKey($referenceKey)
            ->setCreatedAt(new \DateTimeImmutable());

        $this->entityManager->persist($transaction);
    }
}
