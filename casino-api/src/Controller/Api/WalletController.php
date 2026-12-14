<?php

namespace App\Controller\Api;

use App\Entity\User;
use App\Service\WalletService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/wallet')]
class WalletController extends AbstractController
{
    public function __construct(
        private WalletService $walletService
    ) {
    }

    /**
     * Consulter le solde virtuel.
     */
    #[Route('', name: 'api_wallet_balance', methods: ['GET'])]
    public function balance(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'success' => false,
                'message' => 'Authentification requise.',
            ], 401);
        }

        return $this->json([
            'success' => true,
            'wallet' => $this->walletService->getBalance($user),
        ]);
    }

    /**
     * Consulter l'historique des transactions.
     */
    #[Route('/transactions', name: 'api_wallet_transactions', methods: ['GET'])]
    public function transactions(Request $request): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'success' => false,
                'message' => 'Authentification requise.',
            ], 401);
        }

        $limit = $request->query->getInt('limit', 20);
        $offset = $request->query->getInt('offset', 0);

        try {
            $transactions = $this->walletService->getTransactions(
                $user,
                $limit,
                $offset
            );
        } catch (\InvalidArgumentException $exception) {
            return $this->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 400);
        }

        $data = [];

        foreach ($transactions as $transaction) {
            $data[] = [
                'id' => $transaction->getId(),
                'type' => $transaction->getType(),
                'amount' => $transaction->getAmount(),
                'balanceBefore' => $transaction->getBalanceBefore(),
                'balanceAfter' => $transaction->getBalanceAfter(),
                'description' => $transaction->getDescription(),
                'createdAt' => $transaction->getCreatedAt()?->format(
                    \DateTimeInterface::ATOM
                ),
            ];
        }

        return $this->json([
            'success' => true,
            'transactions' => $data,
            'pagination' => [
                'limit' => $limit,
                'offset' => $offset,
                'count' => count($data),
            ],
        ]);
    }
}
