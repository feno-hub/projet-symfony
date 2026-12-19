<?php

namespace App\Controller\Api;

use App\DTO\RegistrationDTO;
use App\Entity\User;
use App\Entity\WalletTransaction;
use App\Security\EmailVerify;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class RegistrationController extends AbstractController
{
    #[Route('/api/inscription', name: 'api_register', methods: ['POST'])]
    public function register(
        Request $request,
        ValidatorInterface $validator,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        EmailVerify $emailVerifier
    ): JsonResponse {

        // 1. Récupérer les données JSON
        try {
            $data = $request->toArray();
        } catch (\Symfony\Component\HttpFoundation\Exception\JsonException $e) {
            return $this->json([
                'success' => false,
                'message' => 'Le format JSON envoyé est invalide.'
            ], 400);
        }

        // 2. Créer et remplir le DTO
        $registration = new RegistrationDTO();

        $registration->email = $data['email'] ?? null;
        $registration->username = $data['username'] ?? null;
        $registration->firstName = $data['firstName'] ?? null;
        $registration->lastName = $data['lastName'] ?? null;
        $registration->birthDate = $data['birthDate'] ?? null;
        $registration->country = $data['country'] ?? null;
        $registration->phone = $data['phone'] ?? null;
        $registration->plainPassword = $data['plainPassword'] ?? null;
        $registration->confirmPassword = $data['confirmPassword'] ?? null;
        $registration->currency = $data['currency'] ?? 'EUR';

        $registration->acceptTerms = ($data['acceptTerms'] ?? null) === true;
        $registration->acceptPrivacy = ($data['acceptPrivacy'] ?? null) === true;
        $registration->marketingConsent = ($data['marketingConsent'] ?? null) === true;

        $registration->promoCode = $data['promoCode'] ?? null;
        $registration->referralCode = $data['referralCode'] ?? null;

        // 3. Valider les données du DTO
        $errors = $validator->validate($registration);

        if (count($errors) > 0) {
            $validationErrors = [];

            foreach ($errors as $error) {
                $validationErrors[$error->getPropertyPath()] = $error->getMessage();
            }

            return $this->json([
                'success' => false,
                'message' => 'Certaines informations sont invalides.',
                'errors' => $validationErrors
            ], 422);
        }

        // 4. Vérifier la confirmation du mot de passe
        if ($registration->plainPassword !== $registration->confirmPassword) {
            return $this->json([
                'success' => false,
                'message' => 'Les mots de passe ne correspondent pas.',
                'errors' => [
                    'confirmPassword' => 'La confirmation du mot de passe est incorrecte.'
                ]
            ], 422);
        }

        // 5. Vérifier le format de la date de naissance
        $birthDate = \DateTime::createFromFormat(
            '!Y-m-d',
            $registration->birthDate
        );

        if (
            !$birthDate ||
            $birthDate->format('Y-m-d') !== $registration->birthDate
        ) {
            return $this->json([
                'success' => false,
                'message' => 'La date de naissance est invalide.'
            ], 422);
        }

        // 6. Vérifier que l'utilisateur a au moins 18 ans
        $today = new \DateTime();

        if ($birthDate > $today || $birthDate->diff($today)->y < 18) {
            return $this->json([
                'success' => false,
                'message' => 'Vous devez avoir au moins 18 ans pour créer un compte.'
            ], 422);
        }

        // 7. Vérifier si l'email existe déjà
        $userRepository = $entityManager->getRepository(User::class);

        if ($userRepository->findOneBy(['email' => trim($registration->email)])) {
            return $this->json([
                'success' => false,
                'message' => 'Cette adresse email est déjà utilisée.',
                'errors' => ['email' => 'Cette adresse email est déjà utilisée.']
            ], 409);
        }

        // 8. Vérifier si le pseudo existe déjà
        if ($userRepository->findOneBy(['username' => trim($registration->username)])) {
            return $this->json([
                'success' => false,
                'message' => 'Ce pseudo est déjà utilisé.',
                'errors' => ['username' => 'Ce pseudo est déjà utilisé.']
            ], 409);
        }

        // 9. Vérifier le code de parrainage, s'il existe
        $referrer = null;

        if (!empty($registration->referralCode)) {
            $referrer = $userRepository->findOneBy([
                'referralCode' => trim($registration->referralCode)
            ]);

            if (!$referrer) {
                return $this->json([
                    'success' => false,
                    'message' => 'Le code de parrainage est invalide.',
                    'errors' => [
                        'referralCode' => 'Ce code de parrainage n’existe pas.'
                    ]
                ], 422);
            }
        }

        // 10. Créer le nouvel utilisateur
        $user = new User();

        $user->setEmail(strtolower(trim($registration->email)));
        $user->setUsername(trim($registration->username));
        $user->setFirstName(trim($registration->firstName));
        $user->setLastName(trim($registration->lastName));
        $user->setBirthDate($birthDate);
        $user->setCountry(trim($registration->country));
        $user->setPhone($registration->phone ?: null);
        $user->setCurrency($registration->currency);

        $user->setAcceptTerms(true);
        $user->setAcceptPrivacy(true);
        $user->setIsAdult(true);
        $user->setMarketingConsent($registration->marketingConsent ?? false);

        $user->setPromoCode($registration->promoCode ?: null);

        // Associer le parrain éventuel
        if ($referrer) {
            $user->setReferedBy($referrer);
        }

        // 11. Générer un code de parrainage personnel unique
        do {
            $referralCode = strtoupper(bin2hex(random_bytes(5)));
        } while ($userRepository->findOneBy([
            'referralCode' => $referralCode
        ]));

        $user->setReferralCode($referralCode);

        // 12. Hacher le mot de passe
        $hashedPassword = $passwordHasher->hashPassword(
            $user,
            $registration->plainPassword
        );

        $user->setPassword($hashedPassword);

        // 13. Valider également l'entité User
        $entityErrors = $validator->validate($user);

        if (count($entityErrors) > 0) {
            $validationErrors = [];

            foreach ($entityErrors as $error) {
                $validationErrors[$error->getPropertyPath()] = $error->getMessage();
            }

            return $this->json([
                'success' => false,
                'message' => 'Impossible de créer ce compte.',
                'errors' => $validationErrors
            ], 422);
        }

        // 14. Attribuer les crédits virtuels de bienvenue
        $welcomeBonus = '1000.00';

        $user->setBalance($welcomeBonus);

        $welcomeTransaction = new WalletTransaction();
        $welcomeTransaction->setType('bonus');
        $welcomeTransaction->setAmount($welcomeBonus);
        $welcomeTransaction->setBalanceBefore('0.00');
        $welcomeTransaction->setBalanceAfter($welcomeBonus);
        $welcomeTransaction->setDescription('Bonus de bienvenue ROYAL CASINO');
        $welcomeTransaction->setReferenceKey('welcome_bonus_registration');
        $welcomeTransaction->setCreatedAt(new \DateTimeImmutable());
        $welcomeTransaction->setUser($user);

        // Enregistrer le joueur et sa transaction ensemble
        try {
            $entityManager->persist($user);
            $entityManager->persist($welcomeTransaction);
            $entityManager->flush();

        } catch (UniqueConstraintViolationException $e) {
            return $this->json([
                'success' => false,
                'message' => 'Cette adresse email ou ce pseudo est déjà utilisé.'
            ], 409);
        }

        // 15. Envoyer l'e-mail de vérification

        // 15. Envoyer l'e-mail de vérification
        try {
            $emailVerifier->sendEmailConfirmation($user);

        } catch (TransportExceptionInterface $e) {
            return $this->json([
                'success' => false,
                'accountCreated' => true,
                'emailSent' => false,
                'message' => 'Votre compte a été créé, mais l’e-mail de vérification n’a pas pu être envoyé. Veuillez contacter le support.'
            ], 503);
        }

        // 16. Retourner une réponse sécurisée
        return $this->json([
            'success' => true,
            'accountCreated' => true,
            'emailSent' => true,
            'emailVerificationRequired' => true,
            'message' => 'Votre compte a été créé. Consultez votre boîte e-mail pour confirmer votre adresse.',
            'user' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'username' => $user->getUsername(),
                'referralCode' => $user->getReferralCode()
            ]
        ], 201);
        
    }
}
