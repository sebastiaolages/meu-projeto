<?php

namespace App\Entity;

use App\Repository\TaskRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;


#[ORM\Entity(repositoryClass: TaskRepository::class)]
#[UniqueEntity('title', message: "Já existe uma tarefa com este título")]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'O título é obrigatório')]
    #[Assert\Length(min: 3, minMessage: 'O título deve ter pelo menos 3 caracteres')]
    private ?string $title = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'A categoria é obrigatória')]
    private ?string $category = null;

    #[ORM\Column(type: 'boolean')]
    private ?bool $isCompleted = false;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $dueDate = null;

    #[ORM\ManyToOne]
    private ?User $owner = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this -> title;
    }

    public function setTitle(string $title): self
    {
        $this -> title = $title;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this -> description;
    }

    public function setDescription(string $description): self 
    {
        $this -> description = $description;
        return $this;
    }

    public function getCategory(): ?string
    {
        return $this -> category;
    } 

    public function setCategory(string $category): self 
    {
        $this -> category = $category;
        return $this;
    }

    public function isCompleted(): ?bool
    {
        return $this -> isCompleted;
    }

    public function setIsCompleted(bool $isCompleted): self
    {
        $this -> isCompleted = $isCompleted;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this -> createdAt;
    }

    public function setCreatedAt (\DateTimeInterface $createdAt): self
    {
        $this -> createdAt = $createdAt;
        return $this;
    }

    public function getDueDate(): ?\DateTimeInterface
    {
        return $this -> dueDate;
    }

    public function setDueDate(?\DateTimeInterface $dueDate): self
    {
        $this -> dueDate = $dueDate;
        return $this;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

}
