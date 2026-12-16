<?php

namespace App\Entity;

use App\Repository\TournamentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TournamentRepository::class)]
class Tournament
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $name = null;

    #[ORM\Column(length: 180)]
    private ?string $slug = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 50)]
    private ?string $type = null;

    #[ORM\Column(length: 30)]
    private ?string $status = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $start_at = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $end_at = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $registration_start_at = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $registration_end_at = null;

    #[ORM\Column]
    private ?int $min_bet = null;

    #[ORM\Column]
    private ?int $entry_fee = null;

    #[ORM\Column(nullable: true)]
    private ?int $max_participants = null;

    #[ORM\Column]
    private ?int $number_of_winners = null;

    #[ORM\Column]
    private ?int $prize_pool = null;

    #[ORM\Column(length: 30)]
    private ?string $prize_type = null;

    #[ORM\Column]
    private array $prize_distribution = [];

    #[ORM\Column(nullable: true)]
    private ?array $scoring_rules = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updated_at = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getStartAt(): ?\DateTimeImmutable
    {
        return $this->start_at;
    }

    public function setStartAt(\DateTimeImmutable $start_at): static
    {
        $this->start_at = $start_at;

        return $this;
    }

    public function getEndAt(): ?\DateTimeImmutable
    {
        return $this->end_at;
    }

    public function setEndAt(\DateTimeImmutable $end_at): static
    {
        $this->end_at = $end_at;

        return $this;
    }

    public function getRegistrationStartAt(): ?\DateTimeImmutable
    {
        return $this->registration_start_at;
    }

    public function setRegistrationStartAt(?\DateTimeImmutable $registration_start_at): static
    {
        $this->registration_start_at = $registration_start_at;

        return $this;
    }

    public function getRegistrationEndAt(): ?\DateTimeImmutable
    {
        return $this->registration_end_at;
    }

    public function setRegistrationEndAt(?\DateTimeImmutable $registration_end_at): static
    {
        $this->registration_end_at = $registration_end_at;

        return $this;
    }

    public function getMinBet(): ?int
    {
        return $this->min_bet;
    }

    public function setMinBet(int $min_bet): static
    {
        $this->min_bet = $min_bet;

        return $this;
    }

    public function getEntryFee(): ?int
    {
        return $this->entry_fee;
    }

    public function setEntryFee(int $entry_fee): static
    {
        $this->entry_fee = $entry_fee;

        return $this;
    }

    public function getMaxParticipants(): ?int
    {
        return $this->max_participants;
    }

    public function setMaxParticipants(?int $max_participants): static
    {
        $this->max_participants = $max_participants;

        return $this;
    }

    public function getNumberOfWinners(): ?int
    {
        return $this->number_of_winners;
    }

    public function setNumberOfWinners(int $number_of_winners): static
    {
        $this->number_of_winners = $number_of_winners;

        return $this;
    }

    public function getPrizePool(): ?int
    {
        return $this->prize_pool;
    }

    public function setPrizePool(int $prize_pool): static
    {
        $this->prize_pool = $prize_pool;

        return $this;
    }

    public function getPrizeType(): ?string
    {
        return $this->prize_type;
    }

    public function setPrizeType(string $prize_type): static
    {
        $this->prize_type = $prize_type;

        return $this;
    }

    public function getPrizeDistribution(): array
    {
        return $this->prize_distribution;
    }

    public function setPrizeDistribution(array $prize_distribution): static
    {
        $this->prize_distribution = $prize_distribution;

        return $this;
    }

    public function getScoringRules(): ?array
    {
        return $this->scoring_rules;
    }

    public function setScoringRules(?array $scoring_rules): static
    {
        $this->scoring_rules = $scoring_rules;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updated_at): static
    {
        $this->updated_at = $updated_at;

        return $this;
    }
}
