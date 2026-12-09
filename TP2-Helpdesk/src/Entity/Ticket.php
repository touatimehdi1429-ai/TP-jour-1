<?php

declare(strict_types=1);

require_once __DIR__ . '/../Contract/NotifiableInterface.php';
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Technician.php';
require_once __DIR__ . '/Comment.php';

/** Demande informatique créée par un utilisateur et suivie par le Helpdesk. */
class Ticket implements NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?Technician $assignedTechnician = null;
    /** @var list<Comment> */
    private array $comments = [];

    private const ALLOWED_PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    private const ALLOWED_STATUSES = ['ouvert', 'en_cours', 'ferme'];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        if ($id <= 0) {
            throw new InvalidArgumentException('L’identifiant doit être positif.');
        }

        $this->id = $id;
        $this->description = $description;
        $this->creator = $creator;
        $this->changeTitle($title);
        $this->changePriority($priority);

        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('État invalide.');
        }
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

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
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

    public function display(): void
    {
        echo 'ID : ' . $this->id . PHP_EOL;
        echo 'Titre : ' . $this->title . PHP_EOL;
        echo 'Description : ' . $this->description . PHP_EOL;
        echo 'Priorité : ' . $this->priority . PHP_EOL;
        echo 'État : ' . $this->status . PHP_EOL;
        echo 'Créateur : ' . $this->creator->getName() . PHP_EOL;
        echo 'Technicien : ' . ($this->assignedTechnician?->getName() ?? 'Non affecté') . PHP_EOL;
        echo 'Nombre de commentaires : ' . count($this->comments) . PHP_EOL;
    }

    public function changeTitle(string $newTitle): void
    {
        $newTitle = trim($newTitle);
        if ($newTitle === '') {
            throw new InvalidArgumentException('Le titre ne peut pas être vide.');
        }

        $this->title = $newTitle;
    }

    public function changePriority(string $priority): void
    {
        if (!in_array($priority, self::ALLOWED_PRIORITIES, true)) {
            throw new InvalidArgumentException('Priorité invalide.');
        }

        $this->priority = $priority;
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }

    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' "' . $this->title
            . '" est actuellement ' . $this->status . '.';
    }
}
