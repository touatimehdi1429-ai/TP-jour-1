<?php

declare(strict_types=1);

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

require_once __DIR__ . '/bootstrap.php';

$service = new TicketService(new InMemoryTicketRepository());
$client = new Client(1, 'Alice Martin', 'alice@example.com');

$ticket = $service->createTicket('Écran noir au démarrage', 'Le poste ne démarre pas.', $client, 'haute');
checkSame(1, $ticket->getId(), 'Le service attribue un identifiant au ticket');
checkSame('ouvert', $ticket->getStatus(), 'Un ticket créé possède le statut ouvert');
checkSame($client, $ticket->getCreator(), 'Le ticket est associé à son demandeur');
checkSame($ticket, $service->getTicket(1), 'Le service retrouve le ticket créé');
checkSame(1, count($service->getAllTickets()), 'Le service retourne la liste des tickets');

checkThrows(
    fn() => $service->createTicket('   ', 'Description valide.', $client),
    InvalidArgumentException::class,
    'Le service refuse un titre vide'
);
checkThrows(
    fn() => $service->createTicket('Titre valide', '   ', $client),
    InvalidArgumentException::class,
    'Le service refuse une description vide'
);

$closedTicket = $service->closeTicket(1);
checkSame('ferme', $closedTicket->getStatus(), 'Le service ferme un ticket ouvert');
checkThrows(
    fn() => $service->closeTicket(1),
    DomainException::class,
    'Le service refuse de fermer deux fois le même ticket'
);
$notFound = checkThrows(
    fn() => $service->getTicket(999),
    RuntimeException::class,
    'La consultation d’un ticket absent signale une erreur'
);
checkTrue(str_contains($notFound->getMessage(), '999'), 'Le message d’erreur indique l’identifiant recherché');
checkTrue($service->deleteTicket(1), 'Le service supprime un ticket existant');
checkTrue(!$service->deleteTicket(999), 'Le service signale explicitement un ticket absent lors de la suppression');
