<?php

namespace App\Security;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use SymfonyCasts\Bundle\VerifyEmail\VerifyEmailHelperInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;

class EmailVerify
{
    public function __construct(
        private VerifyEmailHelperInterface $verifyEmailHelper,
        private MailerInterface $mailer,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function sendEmailConfirmation(User $user): void
    {
        $signatureComponents = $this->verifyEmailHelper->generateSignature(
            'api_verify_email',
            (string) $user->getId(),
            $user->getEmail(),
            ['id' => $user->getId()]
        );

        $signedUrl = $signatureComponents->getSignedUrl();

        $username = htmlspecialchars(
            $user->getUsername(),
            ENT_QUOTES,
            'UTF-8'
        );

        $safeUrl = htmlspecialchars(
            $signedUrl,
            ENT_QUOTES,
            'UTF-8'
        );

        $html = <<<HTML
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto;">
            <h1 style="color: #c9a227;">Bienvenue sur ROYAL CASINO !</h1>

            <p>Bonjour {$username},</p>

            <p>Merci pour votre inscription.</p>

            <p>Pour activer votre compte, veuillez confirmer votre adresse e-mail.</p>

            <a href="{$safeUrl}"
               style="display: inline-block; padding: 14px 25px;
               background: #c9a227; color: #000; text-decoration: none;
               font-weight: bold; border-radius: 5px;">
                CONFIRMER MON ADRESSE E-MAIL
            </a>

            <p>Ce lien est valable pendant 24 heures.</p>

            <p>Si vous n'êtes pas à l'origine de cette inscription, ignorez ce message.</p>

            <p>L'équipe ROYAL CASINO</p>
        </div>
        HTML;

        $email = (new Email())
            ->from(new Address(
                'no-reply@royalcasino.test',
                'ROYAL CASINO'
            ))
            ->to($user->getEmail())
            ->subject('Confirmez votre adresse e-mail - ROYAL CASINO')
            ->html($html)
            ->text(
                "Bienvenue sur ROYAL CASINO !\n\n"
                . "Confirmez votre adresse e-mail avec ce lien :\n"
                . $signedUrl
                . "\n\nCe lien est valable pendant 24 heures."
            );

        $this->mailer->send($email);
    }

    /**
     * @throws VerifyEmailExceptionInterface
     */
    public function handleEmailConfirmation(
        Request $request,
        User $user
    ): void {
        $this->verifyEmailHelper->validateEmailConfirmationFromRequest(
            $request,
            (string) $user->getId(),
            $user->getEmail()
        );

        $user->setIsVerified(true);

        $this->entityManager->flush();
    }
}
