<?php

namespace App\Entity;

use App\Repository\ContributorsRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ContributorsRepository::class)]
class Contributors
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
    private ?string $contributor = null;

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

    public function getContributor(): ?string
    {
        return $this->contributor;
    }

    public function setContributor(string $contributor): static
    {
        $this->contributor = $contributor;

        return $this;
    }
}
