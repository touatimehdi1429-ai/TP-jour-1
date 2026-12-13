<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Entities\User;
use PDO;

final class UserRepository implements UserRepositoryInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, firstname, lastname, email, password, role, created_at
             FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => trim($email)]);
        $user = $statement->fetch();
        return $user === false ? null : $user;
    }

    public function findById(int $id): ?User
    {
        $statement = $this->pdo->prepare(
            'SELECT id, firstname, lastname, email, role FROM users WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        if ($row === false) {
            return null;
        }

        return new User(
            (int) $row['id'],
            (string) $row['firstname'],
            (string) $row['lastname'],
            (string) $row['email'],
            (string) $row['role']
        );
    }
}
