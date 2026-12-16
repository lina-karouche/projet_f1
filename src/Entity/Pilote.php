<?php

namespace App\Entity;

use App\Repository\PiloteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PiloteRepository::class)]
class Pilote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 50)]
    private ?string $prenom = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 150)]
    private ?string $nom = null;

    #[ORM\Column]
    private int $points = 12;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $dateDebutF1 = null;

    #[ORM\Column]
    private bool $titulaire = false;

    // actif ou suspendu (passe à suspendu quand points < 1)
    #[ORM\Column(length: 20)]
    private string $statut = 'actif';

    #[ORM\ManyToOne(targetEntity: Ecurie::class, inversedBy: 'pilotes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Ecurie $ecurie = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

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

    public function getPoints(): int
    {
        return $this->points;
    }

    public function setPoints(int $points): static
    {
        $this->points = $points;

        return $this;
    }

    public function getDateDebutF1(): ?\DateTimeInterface
    {
        return $this->dateDebutF1;
    }

    public function setDateDebutF1(\DateTimeInterface $dateDebutF1): static
    {
        $this->dateDebutF1 = $dateDebutF1;

        return $this;
    }

    public function isTitulaire(): bool
    {
        return $this->titulaire;
    }

    public function setTitulaire(bool $titulaire): static
    {
        $this->titulaire = $titulaire;

        return $this;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getEcurie(): ?Ecurie
    {
        return $this->ecurie;
    }

    public function setEcurie(?Ecurie $ecurie): static
    {
        $this->ecurie = $ecurie;

        return $this;
    }
}
