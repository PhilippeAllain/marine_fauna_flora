<?php

namespace App\Entity;

use App\Repository\BibliographyRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: BibliographyRepository::class)]
class Bibliography
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(min: 2, max: 255, minMessage: 'Le mot doit comporter au moins {{ limit }} caractères.', maxMessage: 'Le mot ne peut pas dépasser {{ limit }} caractères.')]
    #[Assert\NotBlank(message: 'Le mot ne peut pas être vide.')]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(min: 2, max: 255, minMessage: 'Le mot doit comporter au moins {{ limit }} caractères.', maxMessage: 'Le mot ne peut pas dépasser {{ limit }} caractères.')]
    #[Assert\NotBlank(message: 'Le mot ne peut pas être vide.')]
    private ?string $book = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getBook(): ?string
    {
        return $this->book;
    }

    public function setBook(string $book): static
    {
        $this->book = $book;

        return $this;
    }
}
