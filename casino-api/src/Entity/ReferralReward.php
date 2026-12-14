<?php

namespace App\Entity;

use App\Repository\ReferralRewardRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReferralRewardRepository::class)]
#[ORM\UniqueConstraint(
    name: 'UNIQ_REFERRAL_REWARD_REFERRED',
    fields: ['referred']
)]
class ReferralReward
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private ?string $eligibleCredits = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2)]
    private ?string $percentage = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private ?string $rewardCredits = null;

    #[ORM\Column(length: 100)]
    private ?string $sourceKey = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'referralRewardsAsReferrer')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $referrer = null;

    #[ORM\ManyToOne(inversedBy: 'referralRewardsAsReferred')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $referred = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEligibleCredits(): ?string
    {
        return $this->eligibleCredits;
    }

    public function setEligibleCredits(string $eligibleCredits): static
    {
        $this->eligibleCredits = $eligibleCredits;

        return $this;
    }

    public function getPercentage(): ?string
    {
        return $this->percentage;
    }

    public function setPercentage(string $percentage): static
    {
        $this->percentage = $percentage;

        return $this;
    }

    public function getRewardCredits(): ?string
    {
        return $this->rewardCredits;
    }

    public function setRewardCredits(string $rewardCredits): static
    {
        $this->rewardCredits = $rewardCredits;

        return $this;
    }

    public function getSourceKey(): ?string
    {
        return $this->sourceKey;
    }

    public function setSourceKey(string $sourceKey): static
    {
        $this->sourceKey = $sourceKey;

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

    public function getReferrer(): ?User
    {
        return $this->referrer;
    }

    public function setReferrer(?User $referrer): static
    {
        $this->referrer = $referrer;

        return $this;
    }

    public function getReferred(): ?User
    {
        return $this->referred;
    }

    public function setReferred(?User $referred): static
    {
        $this->referred = $referred;

        return $this;
    }
}
