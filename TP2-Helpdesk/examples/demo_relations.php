<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

$ticket = new Ticket(
    12,
    'Connexion impossible',
    'Le poste ne parvient pas à joindre le réseau.',
    'haute',
    'ouvert',
    $client
);

$ticket->assignTo($technician);
$comment1 = new Comment(12, $client, 'Le problème est apparu ce matin.');
$comment2 = new Comment(12, $technician, 'Je commence le diagnostic réseau.');
$ticket->addComment($comment1);
$ticket->addComment($comment2);

echo "===== DÉMONSTRATION DES RELATIONS =====" . PHP_EOL;
$ticket->display();
echo PHP_EOL . "Commentaires :" . PHP_EOL;
foreach ($ticket->getComments() as $comment) {
    echo '- ' . $comment->getAuthor()->getName() . ' : ' . $comment->getContent() . PHP_EOL;
}
