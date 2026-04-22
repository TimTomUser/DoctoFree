<?php

namespace App\Entity;

use App\Repository\MedecinRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MedecinRepository::class)]
class Medecin
{
    // ... id et autres champs

    #[ORM\ManyToOne(targetEntity: Specialite::class, inversedBy: 'livres')]
    #[ORM\JoinColumn(nullable: false)] // L'auteur est obligatoire pour un livre
    private ?Specialite $specialite = null;

    public function getSpecialite(): ?specialite { return $this->specialite; }
    public function setSpecialite(?specialite $specialite): self { $this->specialite = $specialite; return $this; }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 55)]
    private ?string $nom = null;

    #[ORM\Column(length: 55)]
    private ?string $prenom = null;

    #[ORM\Column(length: 250)]
    private ?string $rpps = null;

    #[ORM\Column(length: 55)]
    private ?string $telephone = null;

    #[ORM\Column(length: 55)]
    private ?string $email = null;

    #[ORM\OneToMany(mappedBy: 'medecin', targetEntity: RendezVous::class, orphanRemoval: true)]
    private Collection $rendezVous;

    public function __construct()
    {
        $this->rendezVous = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getRpps(): ?string
    {
        return $this->rpps;
    }

    public function setRpps(string $rpps): static
    {
        $this->rpps = $rpps;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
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

    /**
     * @return Collection<int, RendezVous>
     */
    public function getRendezVous(): Collection
    {
        return $this->rendezVous;
    }

    public function addRendezVous(RendezVous $rdv): static
    {
        if (!$this->rendezVous->contains($rdv)) {
            $this->rendezVous->add($rdv);
            $rdv->setMedecin($this);
        }

        return $this;
    }

    public function removeRendezVous(RendezVous $rdv): static
    {
        if ($this->rendezVous->removeElement($rdv)) {
            // set the owning side to null (unless already changed)
            if ($rdv->getMedecin() === $this) {
                $rdv->setMedecin(null);
            }
        }

        return $this;
    }
}
