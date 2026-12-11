<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Ticket;

/** Repository temporaire utilisant un tableau PHP en mémoire. */
class InMemoryTicketRepository implements TicketRepositoryInterface
{
    /** @var array<int, Ticket> */
    private array $tickets = [];

    public function save(Ticket $ticket): Ticket
    {
        $this->tickets[$ticket->getId()] = $ticket;
        return $ticket;
    }

    public function findById(int $id): ?Ticket
    {
        return $this->tickets[$id] ?? null;
    }

    /** @return list<Ticket> */
    public function findAll(): array
    {
        return array_values($this->tickets);
    }

    public function delete(int $id): bool
    {
        if (!isset($this->tickets[$id])) {
            return false;
        }

        unset($this->tickets[$id]);
        return true;
    }
}
