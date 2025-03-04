<?php

namespace App\Entity;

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
    #[Assert\NotBlank(message: "Le type de don ne peut pas être vide")]
    #[Assert\Choice(choices: ["Monétaire", "Matériel", "Autre"], message: "Le type de don doit être soit Monétaire, Matériel ou Autre")]
    private ?string $typeDon = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotBlank(message: "Le montant ne peut pas être vide")]
    #[Assert\Positive(message: "Le montant doit être positif")]
    #[Assert\LessThanOrEqual(value: 1000000, message: "Le montant ne peut pas dépasser 1,000,000")]
    private ?string $montant = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(
        max: 500,
        maxMessage: "Le message ne peut pas dépasser {{ limit }} caractères"
    )]
    private ?string $message = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotBlank(message: "La date du don ne peut pas être vide")]
    #[Assert\Type("\DateTimeInterface")]
    private ?\DateTimeInterface $dateDon = null;

    #[ORM\ManyToOne(inversedBy: 'donations')]
    #[Assert\NotNull(message: "L'événement associé est requis")]
    private ?Event $event = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypeDon(): ?string
    {
        return $this->typeDon;
    }

    public function setTypeDon(string $typeDon): static
    {
        $this->typeDon = $typeDon;

        return $this;
    }

    public function getMontant(): ?string
    {
        return $this->montant;
    }

    public function setMontant(string $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function getDateDon(): ?\DateTimeInterface
    {
        return $this->dateDon;
    }

    public function setDateDon(\DateTimeInterface $dateDon): static
    {
        $this->dateDon = $dateDon;

        return $this;
    }

    public function getEvent(): ?Event
    {
        return $this->event;
    }

    public function setEvent(?Event $event): static
    {
        $this->event = $event;

        return $this;
    }
}
