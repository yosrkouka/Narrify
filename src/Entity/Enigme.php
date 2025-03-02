<?php

namespace App\Entity;
use Symfony\Component\Validator\Constraints as Assert;
use App\Repository\EnigmeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EnigmeRepository::class)]
class Enigme
{
    #[ORM\Id]
     #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'text', length: 500)] 
    #[Assert\Length(min: 10, max: 500, minMessage: "La description doit contenir au moins 10 caractères.", maxMessage: "La description ne peut pas dépasser 500 caractères.")]
    private ?string $description = null;

    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\Length(min: 3, max: 100, minMessage: "La réponse entre 3 et 100.", maxMessage: "La réponse entre 3 et 100.")]
    private ?string $reponseC = null;

    #[ORM\Column(type: 'integer')]
    #[Assert\Range(min: 1, max: 5, notInRangeMessage: "La difficulté doit être entre 1 et 5.")]
    private ?int $difficulte = null;

    #[ORM\Column(type: 'integer')]
    #[Assert\PositiveOrZero(message: "Les points doivent être un nombre positif ou nul.")]
    private ?int $points = null;
    /**
     * @var Collection<int, Recompense>
     */
    #[ORM\OneToMany(targetEntity: Recompense::class, mappedBy: 'enigme', orphanRemoval: true, cascade: ['persist', 'remove'])]
    private Collection $id_recompense;

    
    #[ORM\OneToOne(inversedBy: 'enigme', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Story $story = null;

  

    public function __construct()
    {
        $this->id_recompense = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getReponseC(): ?string
    {
        return $this->reponseC;
    }

    public function setReponseC(string $reponseC): static
    {
        $this->reponseC = $reponseC;

        return $this;
    }

    public function getDifficulte(): ?int
    {
        return $this->difficulte;
    }

    public function setDifficulte(int $difficulte): static
    {
        $this->difficulte = $difficulte;

        return $this;
    }

    public function getPoints(): ?int
    {
        return $this->points;
    }

    public function setPoints(int $points): static
    {
        $this->points = $points;

        return $this;
    }

    /**
     * @return Collection<int, Recompense>
     */

    public function getStory(): ?story
    {
        return $this->story;
    }

    public function setStory(story $story): static
    { 
        $this->story = $story;

        return $this;
    }

   
   

   
}


