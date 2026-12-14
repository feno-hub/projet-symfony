<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\WalletTransactionRepository;
use InvalidArgumentException;

class WalletService
{
    public function __construct(
        private WalletTransactionRepository $transactionRepository
    ) {
    }

    /**
     * Récupère le solde virtuel d'un joueur.
     */
    public function getBalance(User $user): array
    {
        return [
            'balance' => $user->getBalance(),
            'currency' => $user->getCurrency(),
        ];
    }

    /**
     * Récupère l'historique des transactions.
     */
    public function getTransactions(
        User $user,
        int $limit = 20,
        int $offset = 0
    ): array {
        if ($limit < 1 || $limit > 100) {
            throw new InvalidArgumentException(
                'La limite doit être comprise entre 1 et 100.'
            );
        }

        if ($offset < 0) {
            throw new InvalidArgumentException(
                'Le décalage ne peut pas être négatif.'
            );
        }

        return $this->transactionRepository->findBy(
            ['user' => $user],
            ['createdAt' => 'DESC', 'id' => 'DESC'],
            $limit,
            $offset
        );
    }
}
