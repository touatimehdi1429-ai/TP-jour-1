<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Ticket;
use App\Entities\User;
use PDO;

/** Toutes les requêtes SQL des tickets sont centralisées ici. */
final class TicketRepository implements TicketRepositoryInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findAll(): array
    {
        $statement = $this->pdo->query($this->selectWithCreator() . ' ORDER BY t.created_at DESC');
        return $this->mapRows($statement->fetchAll());
    }

    public function findById(int $id): ?Ticket
    {
        $statement = $this->pdo->prepare($this->selectWithCreator() . ' WHERE t.id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row === false ? null : $this->mapRow($row);
    }

    public function findByUserId(int $userId): array
    {
        $statement = $this->pdo->prepare($this->selectWithCreator() . ' WHERE t.user_id = :user_id ORDER BY t.created_at DESC');
        $statement->execute(['user_id' => $userId]);
        return $this->mapRows($statement->fetchAll());
    }

    public function create(Ticket $ticket): int
    {
        $sql = 'INSERT INTO tickets (title, description, priority, status, user_id)
                VALUES (:title, :description, :priority, :status, :user_id)';
        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority(),
            'status' => $ticket->getStatus(),
            'user_id' => $ticket->getUserId(),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(Ticket $ticket): bool
    {
        if ($ticket->getId() <= 0) {
            return false;
        }

        $sql = 'UPDATE tickets
                SET title = :title,
                    description = :description,
                    priority = :priority,
                    status = :status
                WHERE id = :id';
        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority(),
            'status' => $ticket->getStatus(),
            'id' => $ticket->getId(),
        ]);

        // rowCount() peut valoir 0 si les valeurs n'ont pas changé : on vérifie alors l'existence.
        return $statement->rowCount() > 0 || $this->findById($ticket->getId()) !== null;
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM tickets WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->rowCount() > 0;
    }

    private function selectWithCreator(): string
    {
        return 'SELECT t.id, t.title, t.description, t.priority, t.status, t.user_id,
                       t.created_at, t.updated_at,
                       u.id AS creator_id, u.firstname AS creator_firstname,
                       u.lastname AS creator_lastname, u.email AS creator_email,
                       u.role AS creator_role
                FROM tickets t
                INNER JOIN users u ON u.id = t.user_id';
    }

    /** @param list<array<string, mixed>> $rows @return list<Ticket> */
    private function mapRows(array $rows): array
    {
        return array_map(fn (array $row): Ticket => $this->mapRow($row), $rows);
    }

    /** Convertit une ligne SQL en objet métier. */
    private function mapRow(array $row): Ticket
    {
        $creator = new User(
            (int) $row['creator_id'],
            (string) $row['creator_firstname'],
            (string) $row['creator_lastname'],
            (string) $row['creator_email'],
            (string) $row['creator_role']
        );

        return new Ticket(
            (int) $row['id'],
            (string) $row['title'],
            (string) $row['description'],
            (string) $row['priority'],
            (string) $row['status'],
            (int) $row['user_id'],
            $creator->getName(),
            (string) $row['created_at'],
            (string) $row['updated_at']
        );
    }
}
