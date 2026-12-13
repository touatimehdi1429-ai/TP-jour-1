<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use App\Entities\Ticket;
use App\Security\Security;

try {
    Security::startSession();
    $token = Security::csrfToken();
    testTrue(Security::isValidCsrfToken($token), 'Le jeton CSRF émis est valide');
    testTrue(!Security::isValidCsrfToken('bad-token'), 'Le jeton CSRF altéré est refusé');
    testSame('&lt;img src=x onerror=alert(1)&gt;', Security::escape('<img src=x onerror=alert(1)>'), 'htmlspecialchars neutralise une sortie HTML');

    $ticket = new Ticket(5, 'Mon ticket', 'Description assez longue pour le ticket.', 'normal', 'open', 10);
    testTrue(Security::canViewTicket(['id' => 10, 'role' => 'user'], $ticket), 'Le propriétaire peut voir son ticket');
    testTrue(!Security::canViewTicket(['id' => 11, 'role' => 'user'], $ticket), 'Un autre utilisateur ne voit pas le ticket');
    testTrue(Security::canViewTicket(['id' => 11, 'role' => 'technician'], $ticket), 'Un technicien peut consulter le ticket');
    echo "Tests sécurité terminés." . PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, "[ÉCHEC sécurité] " . $exception->getMessage() . PHP_EOL);
    exit(1);
}
