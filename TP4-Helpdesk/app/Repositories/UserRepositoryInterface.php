<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Entities\User;

interface UserRepositoryInterface
{
    /** Retourne la ligne utilisateur avec son hash password pour AuthService. */
    public function findByEmail(string $email): ?array;
    public function findById(int $id): ?User;
}
