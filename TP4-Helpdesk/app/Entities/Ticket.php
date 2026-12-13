<?php

declare(strict_types=1);

namespace App\Entities;

use InvalidArgumentException;

/** Entité Ticket : aucune requête SQL ni logique d'affichage dans cette classe. */
final class Ticket
{
    public const PRIORITIES = ['low', 'normal', 'high', 'urgent'];
    public const STATUSES = ['open', 'in_progress', 'waiting', 'closed'];

    public function __construct(
        private int $id,
        private string $title,
        private string $description,
        private string $priority,
        private string $status,
        private int $userId,
        private string $creatorName = '',
        private ?string $createdAt = null,
        private ?string $updatedAt = null
    ) {
        if ($this->id < 0) {
            throw new InvalidArgumentException('Identifiant de ticket invalide.');
        }
        if ($this->userId <= 0) {
            throw new InvalidArgumentException('Le ticket doit être associé à un utilisateur.');
        }
        $this->setTitle($this->title);
        $this->setDescription($this->description);
        $this->setPriority($this->priority);
        $this->setStatus($this->status);
    }

    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getPriority(): string { return $this->priority; }
    public function getStatus(): string { return $this->status; }
    public function getUserId(): int { return $this->userId; }
    public function getCreatorName(): string { return $this->creatorName; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function getUpdatedAt(): ?string { return $this->updatedAt; }

    public function updateDetails(string $title, string $description, string $priority, ?string $status = null): void
    {
        $this->setTitle($title);
        $this->setDescription($description);
        $this->setPriority($priority);
        if ($status !== null) {
            $this->setStatus($status);
        }
    }

    public function setTitle(string $title): void
    {
        $title = trim($title);
        $titleLength = preg_match_all('/./us', $title);
        if ($title === '' || $titleLength === false || $titleLength > 180) {
            throw new InvalidArgumentException('Le titre est obligatoire et ne doit pas dépasser 180 caractères.');
        }
        $this->title = $title;
    }

    public function setDescription(string $description): void
    {
        $description = trim($description);
        if ($description === '') {
            throw new InvalidArgumentException('La description est obligatoire.');
        }
        $this->description = $description;
    }

    public function setPriority(string $priority): void
    {
        if (!in_array($priority, self::PRIORITIES, true)) {
            throw new InvalidArgumentException('Priorité invalide.');
        }
        $this->priority = $priority;
    }

    public function setStatus(string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }
        $this->status = $status;
    }
}
