<?php

namespace App\Controller\Api;

use App\Entity\User;
use App\Security\EmailVerify;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;

class VerifyEmailController extends AbstractController
{
    #[Route(
        '/api/verification-email/{id}',
        name: 'api_verify_email',
        methods: ['GET']
    )]
    public function verify(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager,
        EmailVerify $emailVerifier
    ): RedirectResponse {

        // URL de la page de confirmation Vue.js
        $frontendUrl = 'http://localhost:5173/verification-email';

        // 1. Rechercher le joueur
        $user = $entityManager
            ->getRepository(User::class)
            ->find($id);

        if (!$user) {
            return $this->redirect(
                $frontendUrl . '?status=error'
            );
        }

        // 2. Vérifier si l'adresse est déjà confirmée
        if ($user->isVerified()) {
            return $this->redirect(
                $frontendUrl . '?status=already'
            );
        }

        // 3. Vérifier le lien signé
        try {
            $emailVerifier->handleEmailConfirmation(
                $request,
                $user
            );
        } catch (VerifyEmailExceptionInterface $exception) {
            return $this->redirect(
                $frontendUrl . '?status=expired'
            );
        }

        // 4. Rediriger après confirmation
        return $this->redirect(
            $frontendUrl . '?status=success'
        );
    }
}
