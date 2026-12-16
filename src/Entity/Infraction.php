<?php

namespace App\Entity;

use App\Repository\InfractionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InfractionRepository::class)]
class Infraction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    private ?string $nomCourse = null;

    #[ORM\Column(length: 500)]
    #[Assert\NotBlank]
    private ?string $description = null;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $date = null;

    // montant de l'amende en euros, null si pas d'amende
    #[ORM\Column(nullable: true)]
    private ?int $montantAmende = null;

    // points de penalite retires au pilote, null si pas de penalite
    #[ORM\Column(nullable: true)]
    private ?int $pointsPenalite = null;

    #[ORM\ManyToOne(targetEntity: Pilote::class)]
    private ?Pilote $pilote = null;

    #[ORM\ManyToOne(targetEntity: Ecurie::class)]
    private ?Ecurie $ecurie = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomCourse(): ?string
    {
        return $this->nomCourse;
    }

    public function setNomCourse(string $nomCourse): static
    {
        $this->nomCourse = $nomCourse;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDate(): ?\DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(\DateTimeInterface $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getMontantAmende(): ?int
    {
        return $this->montantAmende;
    }

    public function setMontantAmende(?int $montantAmende): static
    {
        $this->montantAmende = $montantAmende;

        return $this;
    }

    public function getPointsPenalite(): ?int
    {
        return $this->pointsPenalite;
    }

    public function setPointsPenalite(?int $pointsPenalite): static
    {
        $this->pointsPenalite = $pointsPenalite;

        return $this;
    }

    public function getPilote(): ?Pilote
    {
        return $this->pilote;
    }

    public function setPilote(?Pilote $pilote): static
    {
        $this->pilote = $pilote;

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
