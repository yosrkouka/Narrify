<?php

namespace App\Entity;

use App\Enum\TypeDon;
use App\Enum\StatutDon;
use App\Repository\DonationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DonationRepository::class)]
class Donation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    #[Assert\Choice(callback: [TypeDon::class, 'getTypes'])]
    private ?string $type_don = null;

    #[ORM\Column]
    private ?float $objectif_montant = null;

    #[ORM\Column]
    private ?float $montant_actuel = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $date_debut = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $date_fin = null;

    #[ORM\Column(length: 255)]
    #[Assert\Choice(callback: [StatutDon::class, 'getStatuts'])]
    private ?string $statut = null;

    #[ORM\Column]
    private ?int $beneficiaire_id = null;

    #[ORM\Column(type: Types::ARRAY)]
    private array $donateurs_list = [];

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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getTypeDon(): ?string
    {
        return $this->type_don;
    }

    public function setTypeDon(string $type_don): self
    {
        if (!in_array($type_don, TypeDon::getTypes())) {
            throw new \InvalidArgumentException("Type de don invalide");
        }

        $this->type_don = $type_don;
        return $this;
    }

    public function getObjectifMontant(): ?float
    {
        return $this->objectif_montant;
    }

    public function setObjectifMontant(float $objectif_montant): static
    {
        $this->objectif_montant = $objectif_montant;

        return $this;
    }

    public function getMontantActuel(): ?float
    {
        return $this->montant_actuel;
    }

    public function setMontantActuel(float $montant_actuel): static
    {
        $this->montant_actuel = $montant_actuel;

        return $this;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->date_debut;
    }

    public function setDateDebut(\DateTimeInterface $date_debut): static
    {
        $this->date_debut = $date_debut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->date_fin;
    }

    public function setDateFin(\DateTimeInterface $date_fin): static
    {
        $this->date_fin = $date_fin;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        if (!in_array($statut, StatutDon::getStatuts())) {
            throw new \InvalidArgumentException("Statut invalide");
        }

        $this->statut = $statut;
        return $this;
    }

    public function getBeneficiaireId(): ?int
    {
        return $this->beneficiaire_id;
    }

    public function setBeneficiaireId(int $beneficiaire_id): static
    {
        $this->beneficiaire_id = $beneficiaire_id;

        return $this;
    }

    public function getDonateurs(): Collection
    {
        return $this->donateurs;
    }

    public function addDonateur(User $donateur): self
    {
        if (!$this->donateurs->contains($donateur)) {
            $this->donateurs[] = $donateur;
        }

        return $this;
    }

    public function removeDonateur(User $donateur): self
    {
        $this->donateurs->removeElement($donateur);
        return $this;
    }
}
