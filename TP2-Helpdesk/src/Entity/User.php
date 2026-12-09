<?php

declare(strict_types=1);

/** Classe de base des différents profils de l'application Helpdesk. */
abstract class User
{
    private int $id;
    private string $name;
    private string $email;

    public function __construct(int $id, string $name, string $email)
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('L’identifiant utilisateur doit être positif.');
        }

        $this->id = $id;
        $this->setName($name);
        $this->setEmail($email);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->getName() . ' (' . $this->getRole() . ')';
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Le nom est obligatoire.');
        }

        $this->name = $name;
    }

    public function setEmail(string $email): void
    {
        $email = trim($email);
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        $this->email = $email;
    }

    /** Chaque profil concret doit définir son rôle. */
    abstract public function getRole(): string;
}
