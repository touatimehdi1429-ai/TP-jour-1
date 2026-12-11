<?php

declare(strict_types=1);

namespace App\Entities;

use InvalidArgumentException;

/** Entité métier représentant une demande d'assistance informatique. */
class Ticket
{
    private const ALLOWED_PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    private const ALLOWED_STATUSES = ['ouvert', 'en_cours', 'ferme'];

    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?Technician $assignedTechnician = null;
    /** @var list<Comment> */
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        if ($id <= 0) {
            throw new InvalidArgumentException('L’identifiant du ticket doit être positif.');
        }
        if (trim($description) === '') {
            throw new InvalidArgumentException('La description du ticket est obligatoire.');
        }
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('État de ticket invalide.');
        }

        $this->id = $id;
        $this->description = trim($description);
        $this->creator = $creator;
        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->status = $status;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        if ($comment->getTicketId() !== $this->id) {
            throw new InvalidArgumentException('Ce commentaire appartient à un autre ticket.');
        }

        $this->comments[] = $comment;
    }

    /** @return list<Comment> */
    public function getComments(): array
    {
        return $this->comments;
    }

    public function changeTitle(string $title): void
    {
        $title = trim($title);
        if ($title === '') {
            throw new InvalidArgumentException('Le titre du ticket est obligatoire.');
        }

        $this->title = $title;
    }

    public function changePriority(string $priority): void
    {
        if (!in_array($priority, self::ALLOWED_PRIORITIES, true)) {
            throw new InvalidArgumentException('Priorité de ticket invalide.');
        }

        $this->priority = $priority;
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }
}
