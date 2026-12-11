<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Entities\Ticket;
use App\Entities\User;
use App\Services\TicketService;

/** Coordonne les actions et délègue les décisions au service métier. */
class TicketController
{
    public function __construct(private TicketService $ticketService)
    {
    }

    /** @return list<Ticket> */
    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): Ticket
    {
        return $this->ticketService->getTicket($id);
    }

    public function create(
        string $title,
        string $description,
        User $requester,
        string $priority = 'normale'
    ): Ticket {
        return $this->ticketService->createTicket($title, $description, $requester, $priority);
    }

    public function close(int $id): Ticket
    {
        return $this->ticketService->closeTicket($id);
    }
}
