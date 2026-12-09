<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');
$ticket = new Ticket(12, 'Connexion impossible', 'Problème réseau.', 'haute', 'ouvert', $client);

checkSame($client, $ticket->getCreator(), 'Le créateur du ticket est conservé');
checkSame(0, count($ticket->getComments()), 'La collection de commentaires est initialisée');
checkSame(null, $ticket->getAssignedTechnician(), 'Un ticket neuf est sans technicien affecté');
$ticket->assignTo($technician);
checkSame($technician, $ticket->getAssignedTechnician(), 'Le technicien choisi est affecté');
$ticket->unassign();
checkSame(null, $ticket->getAssignedTechnician(), 'L’affectation peut être retirée');

$comment1 = new Comment(12, $client, 'Le problème est apparu ce matin.');
$comment2 = new Comment(12, $technician, 'Je commence le diagnostic.');
$ticket->addComment($comment1);
$ticket->addComment($comment2);
checkSame(2, count($ticket->getComments()), 'Deux commentaires peuvent être ajoutés');
checkSame($comment1, $ticket->getComments()[0], 'Le premier commentaire récupéré est le bon');
checkSame($comment2, $ticket->getComments()[1], 'Le deuxième commentaire récupéré est le bon');
checkThrows(
    fn() => $ticket->addComment(new Comment(99, $client, 'Mauvais ticket')),
    InvalidArgumentException::class,
    'Un commentaire destiné à un autre ticket est refusé'
);
