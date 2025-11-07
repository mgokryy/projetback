<?php

namespace App\Entity;

use App\Repository\InfractionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InfractionRepository::class)]
class Infraction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $penalite = 3;

    #[ORM\Column(length: 255)]
    private ?string $nom_course = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTime $date_infraction = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Pilote $pilote = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPenalite(): ?int
    {
        return $this->penalite;
    }

    public function setPenalite(?int $penalite): static
    {
        $this->penalite = $penalite;

        return $this;
    }

    public function getNomCourse(): ?string
    {
        return $this->nom_course;
    }

    public function setNomCourse(string $nom_course): static
    {
        $this->nom_course = $nom_course;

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

    public function getDateInfraction(): ?\DateTime
    {
        return $this->date_infraction;
    }

    public function setDateInfraction(\DateTime $date_infraction): static
    {
        $this->date_infraction = $date_infraction;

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
}
