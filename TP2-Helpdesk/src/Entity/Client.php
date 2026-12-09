<?php

declare(strict_types=1);

require_once __DIR__ . '/User.php';

/** Utilisateur qui signale les incidents au service informatique. */
class Client extends User
{
    public function getRole(): string
    {
        return 'Client';
    }
}
