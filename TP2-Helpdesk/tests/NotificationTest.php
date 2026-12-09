<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$ticket = new Ticket(12, 'Connexion impossible', 'Problème réseau.', 'haute', 'ouvert', $client);
$comment = new Comment(12, $client, 'Merci de prendre en charge ma demande.');

checkTrue($ticket instanceof NotifiableInterface, 'Ticket implémente NotifiableInterface');
checkTrue($comment instanceof NotifiableInterface, 'Comment implémente NotifiableInterface');
checkTrue(str_contains($ticket->getNotificationMessage(), '#12'), 'Le message du ticket contient son identifiant');
checkTrue(str_contains($ticket->getNotificationMessage(), 'Connexion impossible'), 'Le message du ticket contient son titre');
checkTrue(str_contains($ticket->getNotificationMessage(), 'ouvert'), 'Le message du ticket contient son état');
checkTrue(str_contains($comment->getNotificationMessage(), '#12'), 'Le message du commentaire identifie le ticket');

ob_start();
$items = [$ticket, $comment];
foreach ($items as $item) {
    displayNotification($item);
}
$output = ob_get_clean();
checkTrue(str_contains($output, 'Connexion impossible'), 'La fonction polymorphe affiche la notification du ticket');
checkTrue(str_contains($output, 'nouveau commentaire'), 'La fonction polymorphe affiche la notification du commentaire');
