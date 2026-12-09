<?php

declare(strict_types=1);

require_once __DIR__ . '/../Contract/NotifiableInterface.php';
require_once __DIR__ . '/User.php';

/** Message rédigé par un utilisateur et rattaché à un ticket. */
class Comment implements NotifiableInterface
{
    private int $ticketId;
    private User $author;
    private string $content;

    public function __construct(int $ticketId, User $author, string $content)
    {
        if ($ticketId <= 0) {
            throw new InvalidArgumentException('L’identifiant du ticket doit être positif.');
        }

        $content = trim($content);
        if ($content === '') {
            throw new InvalidArgumentException('Le contenu du commentaire ne peut pas être vide.');
        }

        $this->ticketId = $ticketId;
        $this->author = $author;
        $this->content = $content;
    }

    public function getTicketId(): int
    {
        return $this->ticketId;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire a été ajouté au ticket #' . $this->ticketId . ' par '
            . $this->author->getName() . '.';
    }
}
