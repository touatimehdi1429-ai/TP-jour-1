<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);
$requester = new Client(1, 'Alice Martin', 'alice@example.com');

echo "===== CREATION DES TICKETS =====" . PHP_EOL;
$firstTicket = $controller->create(
    'Écran noir au démarrage',
    'L’ordinateur affiche un écran noir au démarrage.',
    $requester,
    'haute'
);
$controller->create(
    'Problème de messagerie',
    'La messagerie ne permet plus d’envoyer de messages.',
    $requester,
    'normale'
);

$displayTickets = static function (array $tickets): void {
    foreach ($tickets as $ticket) {
        echo sprintf(
            "#%d | %s | priorité : %s | statut : %s | demandeur : %s",
            $ticket->getId(),
            $ticket->getTitle(),
            $ticket->getPriority(),
            $ticket->getStatus(),
            $ticket->getCreator()->getName()
        ) . PHP_EOL;
    }
};

echo PHP_EOL . "===== LISTE INITIALE =====" . PHP_EOL;
$displayTickets($controller->index());

echo PHP_EOL . "===== DETAIL DU PREMIER TICKET =====" . PHP_EOL;
$detail = $controller->show($firstTicket->getId());
echo $detail->getTitle() . ' - ' . $detail->getDescription() . PHP_EOL;

echo PHP_EOL . "===== FERMETURE DU PREMIER TICKET =====" . PHP_EOL;
$controller->close($firstTicket->getId());
$displayTickets($controller->index());

echo PHP_EOL . "===== VERIFICATION DE LA DOUBLE FERMETURE =====" . PHP_EOL;
try {
    $controller->close($firstTicket->getId());
    echo "ERREUR : le service aurait dû refuser cette opération." . PHP_EOL;
    exit(1);
} catch (DomainException $exception) {
    echo 'Opération refusée correctement : ' . $exception->getMessage() . PHP_EOL;
}
