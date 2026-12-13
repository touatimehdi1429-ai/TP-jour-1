<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\UserRepositoryInterface;

/** Vérifie les identifiants sans exposer le hash du mot de passe à la session. */
final class AuthService
{
    public function __construct(private UserRepositoryInterface $users)
    {
    }

    /** @return array{id:int,firstname:string,lastname:string,email:string,role:string}|null */
    public function authenticate(string $email, string $password): ?array
    {
        $email = trim($email);
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || $password === '') {
            return null;
        }

        $user = $this->users->findByEmail($email);
        if ($user === null || !isset($user['password']) || !password_verify($password, (string) $user['password'])) {
            return null;
        }

        return [
            'id' => (int) $user['id'],
            'firstname' => (string) $user['firstname'],
            'lastname' => (string) $user['lastname'],
            'email' => (string) $user['email'],
            'role' => (string) $user['role'],
        ];
    }
}
