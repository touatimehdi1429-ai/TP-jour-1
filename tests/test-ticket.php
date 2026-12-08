<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Ticket.php';

function assertSameValue(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(
            $message . ' (attendu : ' . var_export($expected, true)
            . ', obtenu : ' . var_export($actual, true) . ')'
        );
    }

    echo "[OK] {$message}" . PHP_EOL;
}

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    'L’ordinateur ne s’allume plus.',
    'haute',
    'ouvert'
);

$ticket2 = new Ticket(
    2,
    'Impossible d’accéder à la messagerie',
    'La connexion à la messagerie échoue.',
    'normale',
    'ouvert'
);

assertSameValue(1, $ticket1->getId(), 'Le premier ticket est créé');
assertSameValue(2, $ticket2->getId(), 'Le deuxième ticket est créé');
assertSameValue(
    'Ordinateur ne démarre plus',
    $ticket1->getTitle(),
    'Chaque ticket conserve son propre titre'
);

$ticket1->changeTitle('Ordinateur hors service');
assertSameValue('Ordinateur hors service', $ticket1->getTitle(), 'Le titre est modifié');

$ticket1->changePriority('critique');
assertSameValue('critique', $ticket1->getPriority(), 'La priorité valide est acceptée');

$ticket1->close();
assertSameValue('ferme', $ticket1->getStatus(), 'Le ticket est fermé');

try {
    $ticket1->changePriority('urgente++');
    throw new RuntimeException('Une priorité invalide aurait dû être refusée.');
} catch (InvalidArgumentException $exception) {
    echo "[OK] Une priorité invalide est refusée" . PHP_EOL;
}

try {
    $ticket1->changeTitle('   ');
    throw new RuntimeException('Un titre vide aurait dû être refusé.');
} catch (InvalidArgumentException $exception) {
    echo "[OK] Un titre vide est refusé" . PHP_EOL;
}

try {
    new Ticket(3, 'Ticket test', 'Description', 'normale', 'inconnu');
    throw new RuntimeException('Un état invalide aurait dû être refusé.');
} catch (InvalidArgumentException $exception) {
    echo "[OK] Un état invalide est refusé" . PHP_EOL;
}

echo PHP_EOL . "Tous les tests sont réussis." . PHP_EOL;
