<?php

declare(strict_types=1);

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

require_once __DIR__ . '/bootstrap.php';

$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));
$client = new Client(10, 'Nora Bernard', 'nora@example.com');

checkSame([], $controller->index(), 'Le contrôleur retourne une liste vide au départ');
$created = $controller->create('Problème de messagerie', 'La boîte mail ne répond plus.', $client);
checkSame(1, $created->getId(), 'Le contrôleur crée un ticket en déléguant au service');
checkSame($created, $controller->show(1), 'Le contrôleur retourne le détail du ticket');
checkSame(1, count($controller->index()), 'La liste du contrôleur contient le ticket créé');
checkSame('ferme', $controller->close(1)->getStatus(), 'Le contrôleur déclenche la fermeture via le service');
checkThrows(
    fn() => $controller->show(404),
    RuntimeException::class,
    'Le contrôleur transmet clairement une erreur de ticket inexistant'
);
