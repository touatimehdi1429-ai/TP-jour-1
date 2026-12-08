<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Ticket.php';

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'L’ordinateur refuse de démarrer.',
    'haute',
    'ouvert'
);

$ticket2 = new Ticket(
    2,
    'Problème de connexion Wi-Fi',
    'Impossible de se connecter au réseau.',
    'normale',
    'ouvert'
);

$ticket3 = new Ticket(
    3,
    'Accès à la messagerie impossible',
    'La messagerie ne fonctionne plus.',
    'critique',
    'ouvert'
);

$tickets = [$ticket1, $ticket2, $ticket3];

echo "===== TICKETS INITIAUX =====" . PHP_EOL . PHP_EOL;

foreach ($tickets as $ticket) {
    $ticket->display();
    echo PHP_EOL;
}

$ticket1->changePriority('critique');
$ticket2->changeTitle('Connexion Wi-Fi hors service');
$ticket3->close();

echo "===== TICKETS APRÈS MODIFICATION =====" . PHP_EOL . PHP_EOL;

foreach ($tickets as $ticket) {
    $ticket->display();
    echo PHP_EOL;
}
