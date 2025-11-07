<?php

namespace App\Entity;

use App\Repository\MoteurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MoteurRepository::class)]
class Moteur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $marque = null;

    /**
     * @var Collection<int, Ecurie>
     */
    #[ORM\OneToMany(targetEntity: Ecurie::class, mappedBy: 'moteur')]
    private Collection $ecuries;

    public function __construct()
    {
        $this->ecuries = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    /**
     * @return Collection<int, Ecurie>
     */
    public function getEcuries(): Collection
    {
        return $this->ecuries;
    }

    public function addEcury(Ecurie $ecury): static
    {
        if (!$this->ecuries->contains($ecury)) {
            $this->ecuries->add($ecury);
            $ecury->setMoteur($this);
        }

        return $this;
    }

    public function removeEcury(Ecurie $ecury): static
    {
        if ($this->ecuries->removeElement($ecury)) {
            // set the owning side to null (unless already changed)
            if ($ecury->getMoteur() === $this) {
                $ecury->setMoteur(null);
            }
        }

        return $this;
    }
}
