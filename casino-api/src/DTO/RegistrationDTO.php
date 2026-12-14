<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class RegistrationDTO
{
    #[Assert\NotBlank(message: 'L’adresse email est obligatoire.')]
    #[Assert\Email(message: 'Adresse email invalide.')]
    #[Assert\Length(max: 180)]
    public ?string $email = null;

    #[Assert\NotBlank(message: 'Le pseudo est obligatoire.')]
    #[Assert\Length(min: 3, max: 50)]
    #[Assert\Regex(
        pattern: '/^[a-zA-Z0-9_-]+$/',
        message: 'Le pseudo contient des caractères non autorisés.'
    )]
    public ?string $username = null;

    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    #[Assert\Length(min: 2, max: 100)]
    public ?string $firstName = null;

    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(min: 2, max: 100)]
    public ?string $lastName = null;

    #[Assert\NotBlank(message: 'La date de naissance est obligatoire.')]
    #[Assert\Date(message: 'Date de naissance invalide.')]
    public ?string $birthDate = null;

    #[Assert\NotBlank(message: 'Le pays est obligatoire.')]
    #[Assert\Length(max: 100)]
    public ?string $country = null;

    #[Assert\Length(max: 30)]
    public ?string $phone = null;

    #[Assert\NotBlank(message: 'Le mot de passe est obligatoire.')]
    #[Assert\Length(min: 12, max: 4096)]
    #[Assert\Regex(
        pattern: '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z0-9]).+$/',
        message: 'Le mot de passe doit contenir une minuscule, une majuscule, un chiffre et un caractère spécial.'
    )]
    public ?string $plainPassword = null;

    #[Assert\NotBlank(message: 'La confirmation du mot de passe est obligatoire.')]
    public ?string $confirmPassword = null;

    #[Assert\NotBlank(message: 'La devise est obligatoire.')]
    #[Assert\Choice(choices: ['EUR', 'USD', 'MGA'])]
    public ?string $currency = 'EUR';

    #[Assert\NotNull(message: 'Vous devez accepter les CGU.')]
    #[Assert\IsTrue(message: 'Vous devez accepter les CGU.')]
    public ?bool $acceptTerms = false;

    #[Assert\NotNull(message: 'Vous devez accepter la politique de confidentialité.')]
    #[Assert\IsTrue(message: 'Vous devez accepter la politique de confidentialité.')]
    public ?bool $acceptPrivacy = false;

    #[Assert\Length(max: 50)]
    public ?string $promoCode = null;

    #[Assert\Length(max: 20)]
    public ?string $referralCode = null;

    public ?bool $marketingConsent = false;
}
