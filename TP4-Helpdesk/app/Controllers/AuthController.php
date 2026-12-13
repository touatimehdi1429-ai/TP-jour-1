<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AuthService;

final class AuthController
{
    public function __construct(private AuthService $service)
    {
    }

    public function login(string $email, string $password): ?array
    {
        return $this->service->authenticate($email, $password);
    }
}
