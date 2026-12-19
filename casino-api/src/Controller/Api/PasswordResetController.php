<?php

namespace App\Controller\Api;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use SymfonyCasts\Bundle\ResetPassword\ResetPasswordHelperInterface;
use SymfonyCasts\Bundle\ResetPassword\Exception\ResetPasswordExceptionInterface;
use Symfony\Component\Routing\Attribute\Route;

class PasswordResetController extends AbstractController
{
    #[Route('/api/mot-de-passe-oublie', name: 'api_forgot_password', methods: ['POST'])]
    public function requestReset(
        Request $request,
        EntityManagerInterface $entityManager,
        ResetPasswordHelperInterface $resetPasswordHelper,
        MailerInterface $mailer
    ): JsonResponse {
        try {
            $data = $request->toArray();
        } catch (\JsonException) {
            return $this->json([
                'success' => false,
                'message' => 'Les données envoyées sont invalides.',
            ], 400);
        }

        $email = trim($data['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json([
                'success' => false,
                'message' => 'Veuillez saisir une adresse e-mail valide.',
            ], 400);
        }

        $user = $entityManager->getRepository(User::class)
            ->findOneBy(['email' => $email]);

        // Réponse identique, que le compte existe ou non.
        $successResponse = $this->json([
            'success' => true,
            'message' => 'Si un compte correspond à cette adresse, un e-mail de réinitialisation sera envoyé.',
        ]);

        if (!$user) {
            return $successResponse;
        }

        try {
            $resetToken = $resetPasswordHelper->generateResetToken($user);
        } catch (ResetPasswordExceptionInterface) {
            return $successResponse;
        }

        $resetUrl = 'http://localhost:5173/reinitialiser-mot-de-passe/'
            . $resetToken->getToken();

        $emailMessage = (new TemplatedEmail())
            ->from(new Address('no-reply@royalcasino.test', 'ROYAL CASINO'))
            ->to($user->getEmail())
            ->subject('Réinitialisation de votre mot de passe - ROYAL CASINO')
            ->htmlTemplate('reset_password/api_email.html.twig')
            ->context([
                'user' => $user,
                'resetUrl' => $resetUrl,
                'expirationMinutes' => 30,
            ]);

        try {
            $mailer->send($emailMessage);
        } catch (TransportExceptionInterface) {
            // Ne pas exposer les détails SMTP à l'utilisateur.
            return $this->json([
                'success' => false,
                'message' => 'Impossible d’envoyer l’e-mail pour le moment. Réessayez plus tard.',
            ], 503);
        }

        return $successResponse;
    }

    #[Route('/api/reinitialiser-mot-de-passe', name: 'api_reset_password', methods: ['POST'])]
    public function resetPassword(
        Request $request,
        ResetPasswordHelperInterface $resetPasswordHelper,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        try {
            $data = $request->toArray();
        } catch (\JsonException) {
            return $this->json([
                'success' => false,
                'message' => 'Les données envoyées sont invalides.',
            ], 400);
        }

        $token = trim($data['token'] ?? '');
        $password = $data['password'] ?? '';
        $confirmation = $data['confirmation'] ?? '';

        if ($token === '' || $password === '' || $confirmation === '') {
            return $this->json([
                'success' => false,
                'message' => 'Tous les champs sont obligatoires.',
            ], 400);
        }

        if (strlen($password) < 12) {
            return $this->json([
                'success' => false,
                'message' => 'Le mot de passe doit contenir au moins 12 caractères.',
            ], 400);
        }

        if ($password !== $confirmation) {
            return $this->json([
                'success' => false,
                'message' => 'Les mots de passe ne correspondent pas.',
            ], 400);
        }

        try {
            $user = $resetPasswordHelper->validateTokenAndFetchUser($token);
        } catch (ResetPasswordExceptionInterface) {
            return $this->json([
                'success' => false,
                'message' => 'Ce lien est invalide ou a expiré. Veuillez demander un nouveau lien.',
            ], 400);
        }

        if (!$user instanceof User) {
            return $this->json([
                'success' => false,
                'message' => 'Utilisateur introuvable.',
            ], 400);
        }

        $resetPasswordHelper->removeResetRequest($token);

        $hashedPassword = $passwordHasher->hashPassword(
            $user,
            $password
        );

        $user->setPassword($hashedPassword);

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Votre mot de passe a été réinitialisé avec succès.',
        ]);
    }
}
