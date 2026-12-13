<?php

declare(strict_types=1);

namespace App\Services;

use App\Entities\Ticket;
use App\Repositories\TicketRepositoryInterface;
use App\Repositories\UserRepositoryInterface;
use DomainException;
use InvalidArgumentException;
use RuntimeException;

/** Applique les règles métier, sans connaître PDO ni les requêtes SQL. */
final class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $tickets,
        private UserRepositoryInterface $users
    ) {
    }

    public function createTicket(string $title, string $description, string $priority, int $userId): int
    {
        $title = trim($title);
        $description = trim($description);

        if ($title === '') {
            throw new InvalidArgumentException('Le titre est obligatoire et ne doit pas dépasser 180 caractères.');
        }
        $descriptionLength = preg_match_all('/./us', $description);
        if ($descriptionLength === false || $descriptionLength < 10) {
            throw new InvalidArgumentException('La description doit contenir au moins 10 caractères.');
        }
        if (!in_array($priority, Ticket::PRIORITIES, true)) {
            throw new InvalidArgumentException('La priorité sélectionnée est invalide.');
        }
        if ($this->users->findById($userId) === null) {
            throw new DomainException('Le demandeur associé au ticket est introuvable.');
        }

        $ticket = new Ticket(0, $title, $description, $priority, 'open', $userId);
        return $this->tickets->create($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->tickets->findById($id);
        if ($ticket === null) {
            throw new RuntimeException('Ticket introuvable : identifiant ' . $id . '.');
        }
        return $ticket;
    }

    /** @return list<Ticket> */
    public function getAllTickets(): array
    {
        return $this->tickets->findAll();
    }

    /** @return list<Ticket> */
    public function getTicketsForUser(int $userId): array
    {
        return $this->tickets->findByUserId($userId);
    }

    public function updateTicket(
        int $ticketId,
        string $title,
        string $description,
        string $priority,
        ?string $status,
        int $actorId,
        string $actorRole
    ): bool {
        $ticket = $this->getTicket($ticketId);
        $this->assertCanAccess($ticket, $actorId, $actorRole);

        $descriptionLength = preg_match_all('/./us', trim($description));
        if ($descriptionLength === false || $descriptionLength < 10) {
            throw new InvalidArgumentException('La description doit contenir au moins 10 caractères.');
        }

        if ($actorRole === 'user') {
            if ($ticket->getStatus() === 'closed') {
                throw new DomainException('Un ticket fermé ne peut plus être modifié par son demandeur.');
            }
            // Un utilisateur standard ne peut jamais choisir lui-même le statut.
            $status = $ticket->getStatus();
        } elseif (!in_array($actorRole, ['technician', 'admin'], true)) {
            throw new DomainException('Vous ne disposez pas des droits nécessaires.');
        }

        $ticket->updateDetails($title, $description, $priority, $status);
        return $this->tickets->update($ticket);
    }

    public function deleteTicket(int $ticketId, int $actorId, string $actorRole): bool
    {
        $ticket = $this->getTicket($ticketId);
        if ($actorRole === 'admin') {
            return $this->tickets->delete($ticketId);
        }
        if ($actorRole === 'user' && $ticket->getUserId() === $actorId) {
            return $this->tickets->delete($ticketId);
        }

        throw new DomainException('Vous n’êtes pas autorisé à supprimer ce ticket.');
    }

    private function assertCanAccess(Ticket $ticket, int $actorId, string $actorRole): void
    {
        if (in_array($actorRole, ['technician', 'admin'], true)) {
            return;
        }
        if ($actorRole !== 'user' || $ticket->getUserId() !== $actorId) {
            throw new DomainException('Vous n’êtes pas autorisé à accéder à ce ticket.');
        }
    }
}
