<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Patch;
use App\Repository\UserRepository;
use App\State\MeProvider;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    normalizationContext: ['groups' => ['User_read']]
)]
#[Get]
#[Get(uriTemplate: '/me',
    openapiContext: [
        'summary' => 'Retrieves the connected user',
        'description' => 'Retrieves the connected user',
        'responses' => [
            '200' => [
                'description' => 'connected user resource',
                'content' => [
                    'application/ld+json' => [
                        'schema' => [
                            '$ref' => '#/components/schemas/User.jsonld-User_reade_User_me',
                        ],
                    ],
                ],
            ],
        ],
    ],
    normalizationContext: ['groups' => ['User_me']],
    security: "is_granted('ROLE_USER') and object==user",
    provider: MeProvider::class, )]
#[Patch(
    normalizationContext: ['groups' => ['User_read', 'User_me']],
    denormalizationContext: ['groups' => ['User_write']],
    security: "is_granted('ROLE_ADMIN') and user==object"
)]
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['User_read', 'User_me'])]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    #[Groups(['User_write', 'User_me'])]
    private ?string $email = null;

    #[ORM\Column]
    #[Groups(['User_me'])]
    private array $roles = [];

    /**
     * @var ?string The hashed password
     */
    #[ORM\Column]
    #[Groups(['User_write'])]
    private ?string $password = null;

    #[ORM\Column(length: 100)]
    #[Groups(['User_read', 'User_write', 'User_me'])]
    private ?string $login = null;

    #[ORM\Column(length: 40)]
    #[Groups(['User_read', 'User_write', 'User_me'])]
    private ?string $lastname = null;

    #[ORM\Column(length: 30)]
    #[Groups(['User_read', 'User_write',  'User_me'])]
    private ?string $firstname = null;

    #[ORM\OneToMany(mappedBy: 'students', targetEntity: PosteEtudiant::class, orphanRemoval: true)]
    #[Groups(['User_me'])]
    private Collection $posteEtudiants;

    public function __construct()
    {
        $this->posteEtudiants = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(string $login): static
    {
        $this->login = $login;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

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
            $posteEtudiant->setStudents($this);
        }

        return $this;
    }

    public function removePosteEtudiant(PosteEtudiant $posteEtudiant): static
    {
        if ($this->posteEtudiants->removeElement($posteEtudiant)) {
            // set the owning side to null (unless already changed)
            if ($posteEtudiant->getStudents() === $this) {
                $posteEtudiant->setStudents(null);
            }
        }

        return $this;
    }
}
