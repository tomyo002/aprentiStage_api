<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model;
use App\Controller\PosteEtudiantController;
use App\Controller\PosteEtudiantPostController;
use App\Repository\PosteEtudiantRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PosteEtudiantRepository::class)]
#[ApiResource]
#[Get(normalizationContext: ['groups' => ['User_read']], security: "is_granted('ROLE_USER')")]
#[GetCollection(normalizationContext: ['groups' => ['User_read']], security: "is_granted('ROLE_USER')")]
#[Post(
    uriTemplate: '/poste_etudiants/cv/{posteId}/{etudiantId}',
    controller: PosteEtudiantPostController::class,
    openapi: new Model\Operation(
        requestBody: new Model\RequestBody(
            content: new \ArrayObject([
                'multipart/form-data' => [
                    'schema' => [
                        'type' => 'object',
                        'properties' => [
                            'file' => [
                                'type' => 'string',
                                'format' => 'binary',
                            ],
                        ],
                    ],
                ],
            ])
        )
    ),
    normalizationContext: ['groups' => ['User_read']],
    security: "is_granted('ROLE_USER')",
    deserialize: false
),]
#[Patch(normalizationContext: ['groups' => ['User_read']], denormalizationContext: ['groups' => ['User_write']], security: "is_granted('ROLE_USER')")]
#[Delete(security: "is_granted('ROLE_USER')")]
#[Get(
    uriTemplate: '/poste_etudiants/{id}/cv',
    formats: [
        'png' => 'image/png',
    ],
    controller: PosteEtudiantController::class,
    openapiContext: [
        'content' => [
            'image/png' => [
                'schema' => [
                    'type' => 'string',
                    'format' => 'binary',
                ],
            ],
        ],
    ],
    security: "is_granted('ROLE_USER')",
)]
class PosteEtudiant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['User_read'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::BLOB)]
    #[ORM\JoinColumn(nullable: true)]
    private $cv;

    #[ORM\ManyToOne(inversedBy: 'posteEtudiants')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['User_read'])]
    #[ApiProperty(example: '/api/users/0')]
    private ?User $students = null;

    #[ORM\ManyToOne(inversedBy: 'posteEtudiants')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['User_read'])]
    private ?Poste $postes = null;

    #[ORM\Column(length: 10, nullable: false)]
    #[Groups(['User_read', 'User_write'])]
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
