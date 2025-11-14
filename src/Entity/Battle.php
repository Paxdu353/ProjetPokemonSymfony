<?php

namespace App\Entity;

use App\Repository\BattleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BattleRepository::class)]
class Battle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $status = null;

    #[ORM\Column]
    private array $battle_data = [];

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $finishedAt = null;

    #[ORM\ManyToOne(inversedBy: 'battles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Equipe $player1_equipe = null;

    #[ORM\ManyToOne(inversedBy: 'battles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Equipe $player2_equipe = null;

    #[ORM\ManyToOne(inversedBy: 'battles')]
    private ?Equipe $winner_equipe = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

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

    public function getBattleData(): array
    {
        return $this->battle_data;
    }

    public function setBattleData(array $battle_data): static
    {
        $this->battle_data = $battle_data;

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

    public function getFinishedAt(): ?\DateTimeImmutable
    {
        return $this->finishedAt;
    }

    public function setFinishedAt(\DateTimeImmutable $finishedAt): static
    {
        $this->finishedAt = $finishedAt;

        return $this;
    }

    public function getPlayer1Equipe(): ?Equipe
    {
        return $this->player1_equipe;
    }

    public function setPlayer1Equipe(?Equipe $player1_equipe): static
    {
        $this->player1_equipe = $player1_equipe;

        return $this;
    }

    public function getPlayer2Equipe(): ?Equipe
    {
        return $this->player2_equipe;
    }

    public function setPlayer2Equipe(?Equipe $player2_equipe): static
    {
        $this->player2_equipe = $player2_equipe;

        return $this;
    }

    public function getWinnerEquipe(): ?Equipe
    {
        return $this->winner_equipe;
    }

    public function setWinnerEquipe(?Equipe $winner_equipe): static
    {
        $this->winner_equipe = $winner_equipe;

        return $this;
    }
}
