<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$ticket = new Ticket(12, 'Connexion impossible', 'Problème réseau.', 'haute', 'ouvert', $client);
$comment = new Comment(12, $client, 'Merci de prendre en charge ma demande.');

$items = [$ticket, $comment];
foreach ($items as $item) {
    displayNotification($item);
}
