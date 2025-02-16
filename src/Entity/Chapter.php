<?php

namespace App\Entity;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use App\Repository\ChapterRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ChapterRepository::class)]
class Chapter
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ajouter le tag du chapitre')]
    #[Assert\Length(max: 255, maxMessage: 'Tag doit etre un caractere')]
    private ?string $tag = null;  // This will be the version, e.g., 'A', 'B', etc.

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'Contenu ne peut pas etre vide')]
    private ?string $content = null;

    // New relationship to represent choices (array of Chapter entities)
    #[ORM\ManyToMany(targetEntity: Chapter::class)]
    #[ORM\JoinTable(name: 'chapter_choices')]
    private Collection $choices;  // This will hold the possible next chapters

    // Define relationship to Story (One Chapter belongs to One Story)
    #[ORM\ManyToOne(targetEntity: Story::class, inversedBy: 'chapters')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]   // Add onDelete="CASCADE"
    #[Assert\NotBlank(message: 'Selectionner votre histoire')]
    private ?Story $story = null;
    
    #[ORM\Column]
    private ?bool $locked = null;

    public function __construct()
    {
        $this->choices = new ArrayCollection();
        $this->locked=true; // Initialize the collection
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTag(): ?string
    {
        return $this->tag;
    }

    public function setTag(string $tag): static
    {
        $this->tag = $tag;
        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;
        return $this;
    }

    // Getters and setters for choices
  
    public function getChoices(): Collection
    {
        return $this->choices;
    }

    public function setChoices(Collection $choices): static
    {
        $this->choices = $choices;

        return $this;
    }

    // Getter and setter for the Story relation
    public function getStory(): ?Story
    {
        return $this->story;
    }

    public function setStory(?Story $story): static
    {
        $this->story = $story;
        return $this;
    }

    public function isLocked(): ?bool
    {
        return $this->locked;
    }

    public function setLocked(bool $locked): static
    {
        $this->locked = $locked;

        return $this;
    }
}
