<?php

namespace App\Entity;

use App\Enum\TypeEvnm;
use App\Enum\Statut;
use Symfony\Component\Validator\Constraints as Assert; 
use App\Repository\EvenementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EvenementRepository::class)]
class Evenement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le titre ne peut pas être vide.")]
    #[Assert\Length(
        min: 2,
        max: 255,
        minMessage: "Le titre doit contenir au moins 2 caractères.",
        maxMessage: "Le titre ne peut pas dépasser 255 caractères."
    )]
    private ?string $titre = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le type d'événement ne peut pas être vide.")]
    #[Assert\Choice(callback: [TypeEvnm::class, 'getTypes'], message: "Le type d'événement est invalide.")]
    private ?string $type_evnm = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "La description ne peut pas être vide.")]
    #[Assert\Length(
        min: 10,
        max: 1000,
        minMessage: "La description doit contenir au moins 10 caractères.",
        maxMessage: "La description ne peut pas dépasser 1000 caractères."
    )]
    private ?string $description = null;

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
    #[Assert\NotBlank(message: "Le lieu ne peut pas être vide.")]
    #[Assert\Length(
        min: 2,
        max: 255,
        minMessage: "Le lieu doit contenir au moins 2 caractères.",
        maxMessage: "Le lieu ne peut pas dépasser 255 caractères."
    )]
    private ?string $lieu = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "L'ID de l'organisateur ne peut pas être vide.")]
    #[Assert\Positive(message: "L'ID de l'organisateur doit être un nombre positif.")]
    private ?int $organisateur_id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le statut ne peut pas être vide.")]
    #[Assert\Choice(callback: [Statut::class, 'getStatuts'], message: "Le statut est invalide.")]
    private ?string $statut = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Le nombre maximum de participants ne peut pas être vide.")]
    #[Assert\Positive(message: "Le nombre maximum de participants doit être un nombre positif.")]
    private ?int $nombre_max_participant = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "L'ID de la récompense ne peut pas être vide.")]
    #[Assert\Positive(message: "L'ID de la récompense doit être un nombre positif.")]
    private ?int $recompense_id = null;

    #[ORM\Column]
    #[Assert\NotNull(message: "La visibilité ne peut pas être nulle.")]
    private ?bool $visibilite = null;

    #[ORM\Column(type: Types::ARRAY)]
    #[Assert\NotNull(message: "La liste des participants ne peut pas être nulle.")]
    private array $participants = [];

    

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getTypeEvnm(): ?string
    {
        return $this->type_evnm;
    }

    public function setTypeEvnm(string $type_evnm): self
    {
        if (!in_array($type_evnm, TypeEvnm::getTypes())) {
            throw new \InvalidArgumentException("Type d'événement invalide");
        }

        $this->type_evnm = $type_evnm;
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

    public function getLieu(): ?string
    {
        return $this->lieu;
    }

    public function setLieu(string $lieu): static
    {
        $this->lieu = $lieu;

        return $this;
    }

    public function getOrganisateurId(): ?int
    {
        return $this->organisateur_id;
    }

    public function setOrganisateurId(int $organisateur_id): static
    {
        $this->organisateur_id = $organisateur_id;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        if (!in_array($statut, Statut::getStatuts())) {
            throw new \InvalidArgumentException("Statut invalide");
        }

        $this->statut = $statut;
        return $this;
    }

    public function getNombreMaxParticipant(): ?int
    {
        return $this->nombre_max_participant;
    }

    public function setNombreMaxParticipant(int $nombre_max_participant): static
    {
        $this->nombre_max_participant = $nombre_max_participant;

        return $this;
    }

    public function getRecompenseId(): ?int
    {
        return $this->recompense_id;
    }

    public function setRecompenseId(int $recompense_id): static
    {
        $this->recompense_id = $recompense_id;

        return $this;
    }

    public function isVisibilite(): ?bool
    {
        return $this->visibilite;
    }

    public function setVisibilite(bool $visibilite): static
    {
        $this->visibilite = $visibilite;

        return $this;
    }

    public function getParticipants(): Collection
    {
        return $this->participants;
    }

    public function addParticipant(User $participant): self
    {
        if (!$this->participants->contains($participant)) {
            $this->participants[] = $participant;
        }

        return $this;
    }

    public function removeParticipant(User $participant): self
    {
        $this->participants->removeElement($participant);
        return $this;
    }

}
