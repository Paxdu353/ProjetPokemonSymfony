<?php

namespace App\Entity;

use App\Repository\EquipeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EquipeRepository::class)]
class Equipe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'equipes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    /**
     * @var Collection<int, PokemonEquipe>
     */
    #[ORM\OneToMany(targetEntity: PokemonEquipe::class, mappedBy: 'equipe', orphanRemoval: true)]
    private Collection $pokemonEquipes;

    /**
     * @var Collection<int, Battle>
     */
    #[ORM\OneToMany(targetEntity: Battle::class, mappedBy: 'player1_equipe')]
    private Collection $battles;

    public function __construct()
    {
        $this->pokemonEquipes = new ArrayCollection();
        $this->battles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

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

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return Collection<int, PokemonEquipe>
     */
    public function getPokemonEquipes(): Collection
    {
        return $this->pokemonEquipes;
    }

    public function addPokemonEquipe(PokemonEquipe $pokemonEquipe): static
    {
        if (!$this->pokemonEquipes->contains($pokemonEquipe)) {
            $this->pokemonEquipes->add($pokemonEquipe);
            $pokemonEquipe->setEquipe($this);
        }

        return $this;
    }

    public function removePokemonEquipe(PokemonEquipe $pokemonEquipe): static
    {
        if ($this->pokemonEquipes->removeElement($pokemonEquipe)) {
            // set the owning side to null (unless already changed)
            if ($pokemonEquipe->getEquipe() === $this) {
                $pokemonEquipe->setEquipe(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Battle>
     */
    public function getBattles(): Collection
    {
        return $this->battles;
    }

    public function addBattle(Battle $battle): static
    {
        if (!$this->battles->contains($battle)) {
            $this->battles->add($battle);
            $battle->setPlayer1Equipe($this);
        }

        return $this;
    }

    public function removeBattle(Battle $battle): static
    {
        if ($this->battles->removeElement($battle)) {
            // set the owning side to null (unless already changed)
            if ($battle->getPlayer1Equipe() === $this) {
                $battle->setPlayer1Equipe(null);
            }
        }

        return $this;
    }

    public function getPokemonCount(): int
    {
        return $this->pokemonEquipes->count();
    }

    public function isFull(): bool
    {
        return $this->pokemonEquipes->count() >= 6;
    }

    public function canAddPokemon(): bool
    {
        return $this->pokemonEquipes->count() < 6;
    }
}
