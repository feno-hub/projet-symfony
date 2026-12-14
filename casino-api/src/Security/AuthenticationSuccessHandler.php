<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

class AuthenticationSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function onAuthenticationSuccess(
        Request $request,
        TokenInterface $token
    ): ?JsonResponse {

        $user = $token->getUser();

        return new JsonResponse([
            'success' => true,
            'message' => 'Connexion réussie.',
            'user' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'username' => $user->getUsername(),
                'firstName' => $user->getFirstName(),
                'lastName' => $user->getLastName(),
                'balance' => $user->getBalance(),
                'currency' => $user->getCurrency(),
                'referralCode' => $user->getReferralCode(),
            ],
        ], 200);
    }
}
