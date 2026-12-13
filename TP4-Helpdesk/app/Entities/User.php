<?php

declare(strict_types=1);

namespace App\Entities;

use InvalidArgumentException;

/** Représente un utilisateur chargé depuis la base de données. */
final class User
{
    private const ALLOWED_ROLES = ['user', 'technician', 'admin'];

    public function __construct(
        private int $id,
        private string $firstName,
        private string $lastName,
        private string $email,
        private string $role = 'user'
    ) {
        if ($this->id <= 0) {
            throw new InvalidArgumentException('Identifiant utilisateur invalide.');
        }
        $this->firstName = trim($this->firstName);
        $this->lastName = trim($this->lastName);
        $this->email = trim($this->email);

        if ($this->firstName === '' || $this->lastName === '') {
            throw new InvalidArgumentException('Le prénom et le nom sont obligatoires.');
        }
        if (filter_var($this->email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }
        if (!in_array($this->role, self::ALLOWED_ROLES, true)) {
            throw new InvalidArgumentException('Rôle utilisateur invalide.');
        }
    }

    public function getId(): int { return $this->id; }
    public function getFirstName(): string { return $this->firstName; }
    public function getLastName(): string { return $this->lastName; }
    public function getName(): string { return $this->firstName . ' ' . $this->lastName; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }
}
