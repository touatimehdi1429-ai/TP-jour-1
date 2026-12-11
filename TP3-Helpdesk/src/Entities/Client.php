<?php

declare(strict_types=1);

namespace App\Entities;

/** Collaborateur qui peut déposer une demande informatique. */
class Client extends User
{
    public function getRole(): string
    {
        return 'Client';
    }
}
