<?php

declare(strict_types=1);

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;
use DomainException;
use InvalidArgumentException;
use RuntimeException;

/** Contient les règles métier relatives à la gestion des tickets. */
class TicketService
{
    public function __construct(private TicketRepositoryInterface $repository)
    {
    }

    public function createTicket(
        string $title,
        string $description,
        User $requester,
        string $priority = 'normale'
    ): Ticket {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Le titre du ticket est obligatoire.');
        }
        if (trim($description) === '') {
            throw new InvalidArgumentException('La description du ticket est obligatoire.');
        }

        $ticket = new Ticket(
            $this->generateNextId(),
            $title,
            $description,
            $priority,
            'ouvert',
            $requester
        );

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);
        if ($ticket === null) {
            throw new RuntimeException('Ticket introuvable : identifiant ' . $id . '.');
        }

        return $ticket;
    }

    /** @return list<Ticket> */
    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);
        if ($ticket->getStatus() === 'ferme') {
            throw new DomainException('Le ticket #' . $id . ' est déjà fermé.');
        }

        $ticket->close();
        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): bool
    {
        return $this->repository->delete($id);
    }

    private function generateNextId(): int
    {
        $maxId = 0;
        foreach ($this->repository->findAll() as $ticket) {
            $maxId = max($maxId, $ticket->getId());
        }

        return $maxId + 1;
    }
}
