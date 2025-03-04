<?php

namespace App\Entity;

use App\Repository\EventRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EventRepository::class)]
class Event
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @Assert\NotBlank(message="Le titre est obligatoire")
     * @Assert\Length(
     *     min=3,
     *     max=100,
     *     minMessage="Le titre doit contenir au moins {{ limit }} caractères",
     *     maxMessage="Le titre ne peut pas dépasser {{ limit }} caractères"
     * )
     */
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le titre ne peut pas être vide")]
    #[Assert\Length(
        min: 3,
        max: 255,
        minMessage: "Le titre doit contenir au moins {{ limit }} caractères",
        maxMessage: "Le titre ne peut pas dépasser {{ limit }} caractères"
    )]
    private ?string $titre = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le type d'événement ne peut pas être vide")]
    #[Assert\Choice(
        choices: ["Caritatif", "Sportif", "Culturel", "Éducatif", "Autre"],
        message: "Le type d'événement n'est pas valide"
    )]
    private ?string $typeEvenement = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "La description ne peut pas être vide")]
    #[Assert\Length(
        min: 10,
        minMessage: "La description doit contenir au moins {{ limit }} caractères"
    )]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotBlank(message: "La date ne peut pas être vide")]
    #[Assert\GreaterThan(
        value: "today",
        message: "La date doit être ultérieure à aujourd'hui"
    )]
    private ?\DateTimeInterface $date = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le lieu ne peut pas être vide")]
    #[Assert\Length(
        min: 3,
        max: 255,
        minMessage: "Le lieu doit contenir au moins {{ limit }} caractères",
        maxMessage: "Le lieu ne peut pas dépasser {{ limit }} caractères"
    )]
    private ?string $lieu = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Le nombre de participants ne peut pas être vide")]
    #[Assert\Positive(message: "Le nombre de participants doit être positif")]
    #[Assert\LessThanOrEqual(
        value: 1000,
        message: "Le nombre de participants ne peut pas dépasser {{ limit }}"
    )]
    private ?int $nbrParticipant = null;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Assert\PositiveOrZero(message: "L'objectif de collecte doit être positif ou zéro")]
    #[Assert\LessThanOrEqual(
        value: 1000000,
        message: "L'objectif de collecte ne peut pas dépasser {{ limit }}"
    )]
    private $collectObjectif;

    /**
     * @var Collection<int, Donation>
     */
    #[ORM\OneToMany(targetEntity: Donation::class, mappedBy: 'event', cascade: ['remove'])]
    private Collection $donations;

    public function __construct()
    {
        $this->donations = new ArrayCollection();
    }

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

    public function getTypeEvenement(): ?string
    {
        return $this->typeEvenement;
    }

    public function setTypeEvenement(string $typeEvenement): static
    {
        $this->typeEvenement = $typeEvenement;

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

    public function getLieu(): ?string
    {
        return $this->lieu;
    }

    public function setLieu(string $lieu): static
    {
        $this->lieu = $lieu;

        return $this;
    }

    public function getNbrParticipant(): ?int
    {
        return $this->nbrParticipant;
    }

    public function setNbrParticipant(int $nbrParticipant): static
    {
        $this->nbrParticipant = $nbrParticipant;

        return $this;
    }

    /**
     * @return Collection<int, Donation>
     */
    public function getDonations(): Collection
    {
        return $this->donations;
    }

    public function addDonation(Donation $donation): static
    {
        if (!$this->donations->contains($donation)) {
            $this->donations->add($donation);
            $donation->setEvent($this);
        }

        return $this;
    }

    public function removeDonation(Donation $donation): static
    {
        if ($this->donations->removeElement($donation)) {
            // set the owning side to null (unless already changed)
            if ($donation->getEvent() === $this) {
                $donation->setEvent(null);
            }
        }

        return $this;
    }

    public function getCollectObjectif(): ?float
    {
        return $this->collectObjectif;
    }

    public function setCollectObjectif(?float $collectObjectif): self
    {
        $this->collectObjectif = $collectObjectif;
        return $this;
    }

    public function getTotalDonations(): float
    {
        $total = 0;
        foreach ($this->donations as $donation) {
            $total += (float)$donation->getMontant();
        }
        return $total;
    }

    public function getDonationProgress(): float
    {
        if (empty($this->collectObjectif)) {
            return 0;
        }
        $progress = ($this->getTotalDonations() / (float)$this->collectObjectif) * 100;
        return min(100, max(0, $progress)); // Ensure progress is between 0 and 100
    }
}
