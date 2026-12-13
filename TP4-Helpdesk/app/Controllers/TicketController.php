<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Entities\Ticket;
use App\Services\TicketService;

/** Coordonne les demandes web et délègue toutes les règles au service. */
final class TicketController
{
    public function __construct(private TicketService $service)
    {
    }

    /** @param array{id:int,role:string} $actor @return list<Ticket> */
    public function index(array $actor): array
    {
        return in_array($actor['role'], ['technician', 'admin'], true)
            ? $this->service->getAllTickets()
            : $this->service->getTicketsForUser((int) $actor['id']);
    }

    /** @param array{id:int,role:string} $actor */
    public function create(string $title, string $description, string $priority, array $actor): int
    {
        return $this->service->createTicket($title, $description, $priority, (int) $actor['id']);
    }

    /** @param array{id:int,role:string} $actor */
    public function update(int $id, string $title, string $description, string $priority, ?string $status, array $actor): bool
    {
        return $this->service->updateTicket(
            $id, $title, $description, $priority, $status,
            (int) $actor['id'], (string) $actor['role']
        );
    }

    /** @param array{id:int,role:string} $actor */
    public function delete(int $id, array $actor): bool
    {
        return $this->service->deleteTicket($id, (int) $actor['id'], (string) $actor['role']);
    }
}
