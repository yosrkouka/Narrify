<?php

namespace App\Entity;

use App\Repository\RecompenseRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RecompenseRepository::class)]
class Recompense
{
    #[ORM\Id] 
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le type de récompense est obligatoire.")]
    #[Assert\Length(
        min: 3,
        max: 255,
        minMessage: "Le type de récompense doit contenir au moins {{ limit }} caractères.",
        maxMessage: "Le type de récompense ne peut pas dépasser {{ limit }} caractères."
    )]
    private ?string $type_recompense = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotBlank(message: "La date d'expiration est obligatoire.")]
    #[Assert\Type("\DateTimeInterface", message: "Veuillez entrer une date valide.")]
    #[Assert\GreaterThan("today", message: "La date d'expiration doit être ultérieure à aujourd'hui.")]
    private ?\DateTimeInterface $date_expiration = null;

    #[ORM\ManyToOne(inversedBy: 'id_recompense')]
    #[Assert\NotNull(message: "Veuillez associer une énigme à cette récompense.")]
    private ?Enigme $enigme = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypeRecompense(): ?string
    {
        return $this->type_recompense;
    }

    public function setTypeRecompense(string $type_recompense): static
    {
        $this->type_recompense = $type_recompense;

        return $this;
    }

    public function getDateExpiration(): ?\DateTimeInterface
    {
        return $this->date_expiration;
    }

    public function setDateExpiration(\DateTimeInterface $date_expiration): static
    {
        $this->date_expiration = $date_expiration;

        return $this;
    }

    public function getEnigme(): ?Enigme
    {
        return $this->enigme;
    }

    public function setEnigme(?Enigme $enigme): static
    {
        $this->enigme = $enigme;

        return $this;
    }
}
