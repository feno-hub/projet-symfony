<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[UniqueEntity(fields: ['email'], message: 'Cette adresse email est déjà utilisée.')]
#[UniqueEntity(fields: ['username'], message: 'Ce pseudo est déjà utilisé.')]

class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'L’adresse email est obligatoire.')]
    #[Assert\Email(message: 'Veuillez saisir une adresse email valide.')]
    #[Assert\Length(max: 180)]
    private ?string $email = null;

    /**
     * @var list<string>
     */
    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank(message: 'Le pseudo est obligatoire.')]
    #[Assert\Length(min: 3, max: 50)]
    #[Assert\Regex(
        pattern: '/^[a-zA-Z0-9_-]+$/',
        message: 'Le pseudo peut contenir uniquement des lettres, chiffres, tirets et underscores.'
    )]
    private ?string $username = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    #[Assert\Length(min: 2, max: 100)]
    private ?string $firstName = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(min: 2, max: 100)]
    private ?string $lastName = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'La date de naissance est obligatoire.')]
    #[Assert\Type(\DateTime::class)]
    private ?\DateTime $birthDate = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le pays est obligatoire.')]
    #[Assert\Length(max: 100)]
    private ?string $country = null;

    #[ORM\Column(length: 30, nullable: true)]
    #[Assert\Length(max: 30)]
    private ?string $phone = null;

    #[ORM\Column]
    private ?bool $isVerified = null;

    #[ORM\Column]
    private ?bool $isActive = null;

    #[ORM\Column]
    private ?bool $twoFactorEnabled = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $twoFactorSecret = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $lastLoginAt = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private ?string $balance = null;

    #[ORM\Column(length: 3)]
    #[Assert\NotBlank(message: 'La devise est obligatoire.')]
    #[Assert\Regex(pattern: '/^[A-Z]{3}$/')]
    private ?string $currency = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'Le code de parrainage est obligatoire.')]
    #[Assert\Length(max: 20)]
    private ?string $referralCode = null;

    // Relation entre le parrain et ses filleuls à l'inscription.
    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'users')]
    private ?self $referedBy = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'referedBy')]
    private Collection $users;

    #[ORM\Column(length: 50, nullable: true)]
    #[Assert\Length(max: 50)]
    private ?string $promoCode = null;

    #[ORM\Column]
    private ?bool $acceptTerms = null;

    #[ORM\Column]
    private ?bool $acceptPrivacy = null;

    #[ORM\Column]
    private ?bool $isAdult = null;

    #[ORM\Column(nullable: true)]
    private ?bool $marketingConsent = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $avatar = null;

    // Récompenses reçues en tant que parrain.
    /**
     * @var Collection<int, ReferralReward>
     */
    #[ORM\OneToMany(
        mappedBy: 'referrer',
        targetEntity: ReferralReward::class
    )]
    private Collection $referralRewardsAsReferrer;

    // Récompenses associées à cet utilisateur en tant que filleul.
    /**
     * @var Collection<int, ReferralReward>
     */
    #[ORM\OneToMany(
        mappedBy: 'referred',
        targetEntity: ReferralReward::class
    )]
    private Collection $referralRewardsAsReferred;

    /**
     * @var Collection<int, WalletTransaction>
     */
    #[ORM\OneToMany(targetEntity: WalletTransaction::class, mappedBy: 'user')]
    private Collection $walletTransactions;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->referralRewardsAsReferrer = new ArrayCollection();
        $this->referralRewardsAsReferred = new ArrayCollection();

        $this->roles = ['ROLE_USER'];
        $this->isVerified = false;
        $this->isActive = true;
        $this->twoFactorEnabled = false;
        $this->balance = '0.00';
        $this->currency = 'EUR';
        $this->acceptTerms = false;
        $this->acceptPrivacy = false;
        $this->isAdult = false;
        $this->marketingConsent = false;
        $this->createdAt = new \DateTimeImmutable();
        $this->walletTransactions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0" . self::class . "\0password"] = hash(
            'crc32c',
            $this->password ?? ''
        );

        return $data;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;
        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getBirthDate(): ?\DateTime
    {
        return $this->birthDate;
    }

    public function setBirthDate(\DateTime $birthDate): static
    {
        $this->birthDate = $birthDate;
        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
    {
        $this->country = $country;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;
        return $this;
    }

    public function isVerified(): ?bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): static
    {
        $this->isVerified = $isVerified;
        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;
        return $this;
    }

    public function isTwoFactorEnabled(): ?bool
    {
        return $this->twoFactorEnabled;
    }

    public function setTwoFactorEnabled(bool $twoFactorEnabled): static
    {
        $this->twoFactorEnabled = $twoFactorEnabled;
        return $this;
    }

    public function getTwoFactorSecret(): ?string
    {
        return $this->twoFactorSecret;
    }

    public function setTwoFactorSecret(?string $twoFactorSecret): static
    {
        $this->twoFactorSecret = $twoFactorSecret;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getLastLoginAt(): ?\DateTimeImmutable
    {
        return $this->lastLoginAt;
    }

    public function setLastLoginAt(?\DateTimeImmutable $lastLoginAt): static
    {
        $this->lastLoginAt = $lastLoginAt;
        return $this;
    }

    public function getBalance(): ?string
    {
        return $this->balance;
    }

    public function setBalance(string $balance): static
    {
        $this->balance = $balance;
        return $this;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): static
    {
        $this->currency = $currency;
        return $this;
    }

    public function getReferralCode(): ?string
    {
        return $this->referralCode;
    }

    public function setReferralCode(string $referralCode): static
    {
        $this->referralCode = $referralCode;
        return $this;
    }

    public function getReferedBy(): ?self
    {
        return $this->referedBy;
    }

    public function setReferedBy(?self $referedBy): static
    {
        $this->referedBy = $referedBy;
        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(self $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setReferedBy($this);
        }

        return $this;
    }

    public function removeUser(self $user): static
    {
        if ($this->users->removeElement($user)) {
            if ($user->getReferedBy() === $this) {
                $user->setReferedBy(null);
            }
        }

        return $this;
    }

    public function getPromoCode(): ?string
    {
        return $this->promoCode;
    }

    public function setPromoCode(?string $promoCode): static
    {
        $this->promoCode = $promoCode;
        return $this;
    }

    public function isAcceptTerms(): ?bool
    {
        return $this->acceptTerms;
    }

    public function setAcceptTerms(bool $acceptTerms): static
    {
        $this->acceptTerms = $acceptTerms;
        return $this;
    }

    public function isAcceptPrivacy(): ?bool
    {
        return $this->acceptPrivacy;
    }

    public function setAcceptPrivacy(bool $acceptPrivacy): static
    {
        $this->acceptPrivacy = $acceptPrivacy;
        return $this;
    }

    public function isAdult(): ?bool
    {
        return $this->isAdult;
    }

    public function setIsAdult(bool $isAdult): static
    {
        $this->isAdult = $isAdult;
        return $this;
    }

    public function isMarketingConsent(): ?bool
    {
        return $this->marketingConsent;
    }

    public function setMarketingConsent(?bool $marketingConsent): static
    {
        $this->marketingConsent = $marketingConsent;
        return $this;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function setAvatar(?string $avatar): static
    {
        $this->avatar = $avatar;
        return $this;
    }

    /**
     * @return Collection<int, ReferralReward>
     */
    public function getReferralRewardsAsReferrer(): Collection
    {
        return $this->referralRewardsAsReferrer;
    }

    public function addReferralRewardAsReferrer(ReferralReward $reward): static
    {
        if (!$this->referralRewardsAsReferrer->contains($reward)) {
            $this->referralRewardsAsReferrer->add($reward);
            $reward->setReferrer($this);
        }

        return $this;
    }

    public function removeReferralRewardAsReferrer(ReferralReward $reward): static
    {
        if ($this->referralRewardsAsReferrer->removeElement($reward)) {
            if ($reward->getReferrer() === $this) {
                $reward->setReferrer(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ReferralReward>
     */
    public function getReferralRewardsAsReferred(): Collection
    {
        return $this->referralRewardsAsReferred;
    }

    public function addReferralRewardAsReferred(ReferralReward $reward): static
    {
        if (!$this->referralRewardsAsReferred->contains($reward)) {
            $this->referralRewardsAsReferred->add($reward);
            $reward->setReferred($this);
        }

        return $this;
    }

    public function removeReferralRewardAsReferred(ReferralReward $reward): static
    {
        if ($this->referralRewardsAsReferred->removeElement($reward)) {
            if ($reward->getReferred() === $this) {
                $reward->setReferred(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, WalletTransaction>
     */
    public function getWalletTransactions(): Collection
    {
        return $this->walletTransactions;
    }

    public function addWalletTransaction(WalletTransaction $walletTransaction): static
    {
        if (!$this->walletTransactions->contains($walletTransaction)) {
            $this->walletTransactions->add($walletTransaction);
            $walletTransaction->setUser($this);
        }

        return $this;
    }

    public function removeWalletTransaction(
        WalletTransaction $walletTransaction
    ): static {
        throw new \LogicException(
            'Une transaction virtuelle ne peut pas être supprimée.'
        );
    }
}
