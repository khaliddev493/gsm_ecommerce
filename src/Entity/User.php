<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column(type: 'string')]
    private ?string $password = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $name = null;

    // ----------------------------
    // GETTERS / SETTERS
    // ----------------------------
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;
        return $this;
    }

    // ----------------------------
    // MÉTHODES REQUISES PAR UserInterface
    // ----------------------------
    public function getRoles(): array
    {
        // Toujours retourner au moins ROLE_USER
        return ['ROLE_USER'];
    }

    public function getUserIdentifier(): string
    {
        // Symfony 5.3+ remplace getUsername() par getUserIdentifier()
        return (string) $this->email;
    }

    public function getSalt(): ?string
    {
        // Pas nécessaire si tu utilises bcrypt ou sodium
        return null;
    }

    public function eraseCredentials(): void
    {
        // Si tu stockes des données sensibles temporaires, tu peux les effacer ici
    }
}
