<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Ticket;

interface TicketRepositoryInterface
{
    /** @return list<Ticket> */
    public function findAll(): array;
    public function findById(int $id): ?Ticket;
    /** @return list<Ticket> */
    public function findByUserId(int $userId): array;
    public function create(Ticket $ticket): int;
    public function update(Ticket $ticket): bool;
    public function delete(int $id): bool;
}
