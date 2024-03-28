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
use App\Repository\TagRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TagRepository::class)]
#[ApiResource(order: ['id' => 'ASC'])]
#[ApiFilter(OrderFilter::class, properties: ['name'])]
#[Get]
#[GetCollection]
#[Post(security: "is_granted('ROLE_ADMIN')")]
#[Patch(security: "is_granted('ROLE_ADMIN')")]
#[Delete(security: "is_granted('ROLE_ADMIN')")]
class Tag
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $name = null;

    #[ORM\Column(length: 1000)]
    private ?string $description = null;

    #[ORM\OneToMany(mappedBy: 'tag', targetEntity: TagPoste::class)]
    private Collection $tagPostes;

    public function __construct()
    {
        $this->tagPostes = new ArrayCollection();
    }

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
            $tagPoste->setTag($this);
        }

        return $this;
    }

    public function removeTagPoste(TagPoste $tagPoste): static
    {
        if ($this->tagPostes->removeElement($tagPoste)) {
            // set the owning side to null (unless already changed)
            if ($tagPoste->getTag() === $this) {
                $tagPoste->setTag(null);
            }
        }

        return $this;
    }
}
