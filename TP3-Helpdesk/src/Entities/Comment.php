<?php

declare(strict_types=1);

namespace App\Entities;

use InvalidArgumentException;

/** Commentaire associé à un ticket et rédigé par un utilisateur. */
class Comment
{
    private int $ticketId;
    private User $author;
    private string $content;

    public function __construct(int $ticketId, User $author, string $content)
    {
        $content = trim($content);
        if ($ticketId <= 0) {
            throw new InvalidArgumentException('L’identifiant du ticket doit être positif.');
        }
        if ($content === '') {
            throw new InvalidArgumentException('Le commentaire ne peut pas être vide.');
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
}
