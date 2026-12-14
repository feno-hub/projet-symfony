<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class LogoutController extends AbstractController
{
    #[Route('/api/deconnexion', name: 'api_logout', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function logout(
        Request $request,
        TokenStorageInterface $tokenStorage
    ): JsonResponse {

        // Supprimer le token d'authentification
        $tokenStorage->setToken(null);

        // Invalider la session
        $request->getSession()->invalidate();

        return $this->json([
            'success' => true,
            'message' => 'Déconnexion réussie.'
        ]);
    }
}
