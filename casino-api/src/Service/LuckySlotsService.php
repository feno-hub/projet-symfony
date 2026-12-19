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
            // Verrouille le compte pendant toute la partie.
            $lockedUser = $this->entityManager->find(
                User::class,
                $user->getId(),
                LockMode::PESSIMISTIC_WRITE
            );

            if (!$lockedUser instanceof User) {
                throw new RuntimeException('Joueur introuvable.');
            }

            $balanceBefore = $lockedUser->getBalance() ?? '0.00';

            if (bccomp($balanceBefore, (string) $bet, 2) < 0) {
                throw new InvalidArgumentException(
                    'Solde insuffisant pour cette mise.'
                );
            }

            // Débit de la mise.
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

            // Tirage aléatoire réalisé exclusivement côté serveur.
            $symbols = [];

            for ($i = 0; $i < 3; $i++) {
                $symbols[] = self::SYMBOLS[
                    random_int(0, count(self::SYMBOLS) - 1)
                ];
            }

            // Calcul du gain.
            $payout = '0.00';

            if ($symbols[0] === $symbols[1]
                && $symbols[1] === $symbols[2]) {
                $multiplier = self::MULTIPLIERS[$symbols[0]];

                $payout = bcmul(
                    (string) $bet,
                    (string) $multiplier,
                    2
                );
            }

            $balanceAfterGame = bcadd(
                $balanceAfterBet,
                $payout,
                2
            );

            if (bccomp($payout, '0.00', 2) > 0) {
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
                'multiplier' => $payout !== '0.00'
                    ? self::MULTIPLIERS[$symbols[0]]
                    : 0,
                'balance' => $balanceAfterGame,
                'currency' => $lockedUser->getCurrency(),
                'win' => $payout !== '0.00',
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
