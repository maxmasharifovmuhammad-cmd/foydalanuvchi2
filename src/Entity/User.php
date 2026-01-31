<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\Controller\UserCreateAction;
use App\Repository\UserRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ApiResource(
    operations: [
        new GetCollection(),
        new Post(
            uriTemplate: '/users/create',
            controller: UserCreateAction::class,
            validate: false,
            name: 'createUser'
        ),
        new Post(
            uriTemplate: '/users/auth',
            name: 'auth'
        ),
        new Get(),
        new Put(),
        new Delete()
    ],
    normalizationContext: ['groups' => ['user:read']],
    denormalizationContext: ['groups' => ['user:write']],
)]
#[UniqueEntity('email', message: "Bu {{ value }} email allaqachon mavjud.")]
class User implements PasswordAuthenticatedUserInterface, UserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups(['user:write', 'user:read'])]
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ism bo\'sh bo\'lmasligi kerak.')]
    private ?string $fullname = null;

    #[Groups(['user:write'])]
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Familiya bo\'sh bo\'lmasligi kerak.')]
    private ?string $surname = null;

    #[Groups(['user:write', 'user:read'])]
    #[ORM\Column(type: Types::SMALLINT)]
    #[Assert\NotBlank(message: 'Yosh bo\'sh bo\'lmasligi kerak.')]
    private ?int $age = null;

    #[Groups(['user:write'])]
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Parol bo\'sh bo\'lmasligi kerak.')]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    #[Groups(['user:write', 'user:read'])]
    #[Assert\NotBlank(message: 'Email bo\'sh bo\'lmasligi kerak.')]
    #[Assert\Email(message: 'Email formati noto\'g\'ri.')]
    private ?string $email = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullname(): ?string
    {
        return $this->fullname;
    }

    public function setFullname(string $fullname): static
    {
        $this->fullname = $fullname;

        return $this;
    }

    public function getSurname(): ?string
    {
        return $this->surname;
    }

    public function setSurname(string $surname): static
    {
        $this->surname = $surname;

        return $this;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(int $age): static
    {
        $this->age = $age;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }


    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void
    {
        // TODO: Implement eraseCredentials() method.
    }

    public function getUserIdentifier(): string
    {
        return $this->getFullname();
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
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
}
