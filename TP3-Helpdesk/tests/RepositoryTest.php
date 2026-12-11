<?php

declare(strict_types=1);

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

require_once __DIR__ . '/bootstrap.php';

$repository = new InMemoryTicketRepository();
$client = new Client(1, 'Alice Martin', 'alice@example.com');

$first = new Ticket(1, 'Ordinateur ne démarre plus', 'Le poste ne démarre pas.', 'haute', 'ouvert', $client);
$second = new Ticket(2, 'Problème de connexion réseau', 'Le réseau est inaccessible.', 'normale', 'ouvert', $client);
$third = new Ticket(3, 'Installation d’un logiciel', 'Installation demandée.', 'basse', 'en_cours', $client);

checkSame($first, $repository->save($first), 'Le repository enregistre le premier ticket');
checkSame($first, $repository->findById(1), 'Le premier ticket est retrouvé par son identifiant');
$repository->save($second);
$repository->save($third);
checkSame(3, count($repository->findAll()), 'findAll retourne les trois tickets');
checkSame($second, $repository->findById(2), 'Le deuxième ticket est retrouvé');
checkSame(null, $repository->findById(999), 'Un identifiant absent retourne null');
checkTrue($repository->delete(2), 'La suppression d’un ticket existant retourne true');
checkSame(2, count($repository->findAll()), 'Le ticket supprimé ne figure plus dans la liste');
checkTrue(!$repository->delete(999), 'La suppression d’un identifiant absent retourne false');
