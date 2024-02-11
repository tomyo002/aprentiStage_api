<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\PosteEtudiantRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PosteEtudiantRepository::class)]
#[ApiResource]
class PosteEtudiant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::BLOB)]
    private $cv = null;

    #[ORM\ManyToOne(inversedBy: 'posteEtudiants')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $students = null;

    #[ORM\ManyToOne(inversedBy: 'posteEtudiants')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Poste $postes = null;

    #[ORM\Column(length: 10, nullable: false)]
    private ?string $statut = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCv()
    {
        return $this->cv;
    }

    public function setCv($cv): static
    {
        $this->cv = $cv;

        return $this;
    }

    public function getStudents(): ?User
    {
        return $this->students;
    }

    public function setStudents(?User $students): static
    {
        $this->students = $students;

        return $this;
    }

    public function getPostes(): ?Poste
    {
        return $this->postes;
    }

    public function setPostes(?Poste $postes): static
    {
        $this->postes = $postes;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }
}
