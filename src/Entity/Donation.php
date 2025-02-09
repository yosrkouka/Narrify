<?php

namespace App\Entity;

use App\Enum\TypeDon;
use App\Enum\StatutDon;
use App\Repository\DonationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert; 

#[ORM\Entity(repositoryClass: DonationRepository::class)]
class Donation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le nom ne peut pas être vide.")]
    #[Assert\Length(
        min: 2,
        max: 255,
        minMessage: "Le nom doit contenir au moins 2 caractères.",
        maxMessage: "Le nom ne peut pas dépasser 255 caractères."
    )]
    private ?string $nom = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "La description ne peut pas être vide.")]
    #[Assert\Length(
        min: 10,
        max: 1000,
        minMessage: "La description doit contenir au moins 10 caractères.",
        maxMessage: "La description ne peut pas dépasser 1000 caractères."
    )]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le type de don ne peut pas être vide.")]
    #[Assert\Choice(callback: [TypeDon::class, 'getTypes'], message: "Le type de don est invalide.")]
    private ?string $type_don = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "L'objectif de montant ne peut pas être vide.")]
    #[Assert\Positive(message: "L'objectif de montant doit être un nombre positif.")]
    private ?float $objectif_montant = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Le montant actuel ne peut pas être vide.")]
    #[Assert\PositiveOrZero(message: "Le montant actuel doit être un nombre positif ou zéro.")]
    private ?float $montant_actuel = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotBlank(message: "La date de début ne peut pas être vide.")]
    #[Assert\DateTime(message: "La date de début doit être une date valide.")]
    private ?\DateTimeInterface $date_debut = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotBlank(message: "La date de fin ne peut pas être vide.")]
    #[Assert\DateTime(message: "La date de fin doit être une date valide.")]
    #[Assert\GreaterThan(
        propertyPath: "date_debut",
        message: "La date de fin doit être postérieure à la date de début."
    )]
    private ?\DateTimeInterface $date_fin = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le statut ne peut pas être vide.")]
    #[Assert\Choice(callback: [StatutDon::class, 'getStatuts'], message: "Le statut est invalide.")]
    private ?string $statut = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "L'ID du bénéficiaire ne peut pas être vide.")]
    #[Assert\Positive(message: "L'ID du bénéficiaire doit être un nombre positif.")]
    private ?int $beneficiaire_id = null;

    #[ORM\Column(type: Types::ARRAY)]
    #[Assert\NotNull(message: "La liste des donateurs ne peut pas être nulle.")]
    private array $donateurs_list = [];

    // ... (méthodes getters et setters)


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
