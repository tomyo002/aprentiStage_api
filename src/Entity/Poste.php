<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Odm\Filter\OrderFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\PosteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PosteRepository::class)]
#[ApiResource(order: ['start_date' => 'ASC'])]
#[ApiFilter(OrderFilter::class, properties: ['start_date', 'end_date',  'place', 'description', '$tagPostes'])]
#[Get]
#[GetCollection]
#[Post(security: "is_granted('ROLE_ADMIN')")]
#[Patch(security: "is_granted('ROLE_ADMIN')")]
#[Delete(security: "is_granted('ROLE_ADMIN')")]
class Poste
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $label = null;

    #[ORM\Column(length: 255)]
    private ?string $place = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $start_date = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $end_date = null;

    #[ORM\Column(length: 1000)]
    private ?string $description = null;

    #[ORM\OneToMany(mappedBy: 'postes', targetEntity: PosteEtudiant::class, orphanRemoval: true)]
    private Collection $posteEtudiants;

    public function __construct()
    {
        $this->posteEtudiants = new ArrayCollection();
        $this->tagPostes = new ArrayCollection();
    }

    #[ORM\ManyToOne(inversedBy: 'postes')]
    private ?Entreprise $entreprise = null;

    #[ORM\OneToMany(mappedBy: 'poste', targetEntity: TagPoste::class)]
    private Collection $tagPostes;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getPlace(): ?string
    {
        return $this->place;
    }

    public function setPlace(string $place): static
    {
        $this->place = $place;

        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->start_date;
    }

    public function setStartDate(\DateTimeInterface $start_date): static
    {
        $this->start_date = $start_date;

        return $this;
    }

    public function getEndDate(): ?\DateTimeInterface
    {
        return $this->end_date;
    }

    public function setEndDate(\DateTimeInterface $end_date): static
    {
        $this->end_date = $end_date;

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

    /**
     * @return Collection<int, TagPoste>
     */
    public function getTagPostes(): Collection
    {
        return $this->tagPostes;
    }

    public function addTagPoste(TagPoste $tagPoste): static
    {
        if (!$this->tagPostes->contains($tagPoste)) {
            $this->tagPostes->add($tagPoste);
            $tagPoste->setPoste($this);
        }

        return $this;
    }

    public function removeTagPoste(TagPoste $tagPoste): static
    {
        if ($this->tagPostes->removeElement($tagPoste)) {
            // set the owning side to null (unless already changed)
            if ($tagPoste->getPoste() === $this) {
                $tagPoste->setPoste(null);
            }
        }

        return $this;
    }

    public function getEntreprise(): ?Entreprise
    {
        return $this->entreprise;
    }

    public function setEntreprise(?Entreprise $entreprise): static
    {
        $this->entreprise = $entreprise;

        return $this;
    }

    /**
     * @return Collection<int, PosteEtudiant>
     */
    public function getPosteEtudiants(): Collection
    {
        return $this->posteEtudiants;
    }

    public function addPosteEtudiant(PosteEtudiant $posteEtudiant): static
    {
        if (!$this->posteEtudiants->contains($posteEtudiant)) {
            $this->posteEtudiants->add($posteEtudiant);
            $posteEtudiant->setPostes($this);
        }

        return $this;
    }

    public function removePosteEtudiant(PosteEtudiant $posteEtudiant): static
    {
        if ($this->posteEtudiants->removeElement($posteEtudiant)) {
            // set the owning side to null (unless already changed)
            if ($posteEtudiant->getPostes() === $this) {
                $posteEtudiant->setPostes(null);
            }
        }

        return $this;
    }
}
