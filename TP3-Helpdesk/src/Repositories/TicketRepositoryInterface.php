<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Ticket;

/** Contrat d'accès aux tickets, indépendant du type de stockage. */
interface TicketRepositoryInterface
{
    public function save(Ticket $ticket): Ticket;

    public function findById(int $id): ?Ticket;

    /** @return list<Ticket> */
    public function findAll(): array;

    public function delete(int $id): bool;
}
