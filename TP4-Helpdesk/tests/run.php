<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;
use App\Repositories\UserRepositoryInterface;
use App\Security\Security;
use App\Services\AuthService;
use App\Services\TicketService;

final class FakeUsers implements UserRepositoryInterface
{
    public function __construct(private array $byId, private array $byEmail) {}
    public function findByEmail(string $email): ?array { return $this->byEmail[$email] ?? null; }
    public function findById(int $id): ?User { return $this->byId[$id] ?? null; }
}

final class FakeTickets implements TicketRepositoryInterface
{
    private array $items = [];
    private int $nextId = 1;

    public function findAll(): array { return array_values($this->items); }
    public function findById(int $id): ?Ticket { return $this->items[$id] ?? null; }
    public function findByUserId(int $userId): array
    {
        return array_values(array_filter($this->items, static fn (Ticket $ticket): bool => $ticket->getUserId() === $userId));
    }
    public function create(Ticket $ticket): int
    {
        $id = $this->nextId++;
        $this->items[$id] = new Ticket($id, $ticket->getTitle(), $ticket->getDescription(), $ticket->getPriority(), $ticket->getStatus(), $ticket->getUserId());
        return $id;
    }
    public function update(Ticket $ticket): bool
    {
        if (!isset($this->items[$ticket->getId()])) { return false; }
        $this->items[$ticket->getId()] = $ticket;
        return true;
    }
    public function delete(int $id): bool
    {
        if (!isset($this->items[$id])) { return false; }
        unset($this->items[$id]);
        return true;
    }
}

try {
    Security::startSession();
    $user = new User(1, 'Alice', 'Martin', 'alice@example.test', 'user');
    $other = new User(2, 'Karim', 'Dupont', 'karim@example.test', 'user');
    $tech = new User(3, 'Sonia', 'Benali', 'sonia@example.test', 'technician');
    $password = 'LocalTestPassword123!';
    $users = new FakeUsers(
        [1 => $user, 2 => $other, 3 => $tech],
        ['alice@example.test' => ['id' => 1, 'firstname' => 'Alice', 'lastname' => 'Martin', 'email' => 'alice@example.test', 'role' => 'user', 'password' => password_hash($password, PASSWORD_DEFAULT)]]
    );

    echo "=== AuthService ===" . PHP_EOL;
    $auth = new AuthService($users);
    testSame(1, $auth->authenticate('alice@example.test', $password)['id'] ?? null, 'Connexion avec un mot de passe valide');
    testSame(null, $auth->authenticate('alice@example.test', 'incorrect'), 'Refus d’un mauvais mot de passe');
    testSame(null, $auth->authenticate('unknown@example.test', $password), 'Refus d’un e-mail inconnu');
    testTrue(!array_key_exists('password', $auth->authenticate('alice@example.test', $password) ?? []), 'Le hash ne se retrouve pas dans les données de session');

    echo PHP_EOL . "=== TicketService ===" . PHP_EOL;
    $repository = new FakeTickets();
    $service = new TicketService($repository, $users);
    $id = $service->createTicket('Ordinateur en panne', 'Le poste ne démarre plus du tout.', 'high', 1);
    testSame(1, $id, 'Création et attribution d’un identifiant');
    testSame(1, count($service->getTicketsForUser(1)), 'Lecture des tickets du propriétaire');
    testSame('open', $service->getTicket($id)->getStatus(), 'Un ticket neuf reçoit le statut open');
    testThrows(fn () => $service->createTicket('', 'Description suffisamment longue', 'normal', 1), InvalidArgumentException::class, 'Refus d’un titre vide');
    testThrows(fn () => $service->createTicket('Ticket invalide', 'court', 'normal', 1), InvalidArgumentException::class, 'Refus d’une description trop courte');
    testThrows(fn () => $service->createTicket('Ticket invalide', 'Description assez longue', 'unknown', 1), InvalidArgumentException::class, 'Refus d’une priorité inconnue');
    testThrows(fn () => $service->updateTicket($id, 'Intrusion', 'Description de modification', 'normal', null, 2, 'user'), DomainException::class, 'Un utilisateur ne modifie pas le ticket d’un autre');
    testThrows(fn () => $service->updateTicket($id, 'Titre', 'court', 'normal', null, 1, 'user'), InvalidArgumentException::class, 'Refus d’une description trop courte lors d’une modification');
    testTrue($service->updateTicket($id, 'Titre modifié', 'Description modifiée suffisamment longue', 'urgent', null, 1, 'user'), 'Le propriétaire peut modifier son ticket');
    testSame('urgent', $service->getTicket($id)->getPriority(), 'La priorité modifiée est conservée');
    testTrue($service->updateTicket($id, 'Titre modifié', 'Description modifiée suffisamment longue', 'urgent', 'in_progress', 3, 'technician'), 'Un technicien peut modifier le statut');
    testSame('in_progress', $service->getTicket($id)->getStatus(), 'Le statut technicien est enregistré');
    testTrue($service->deleteTicket($id, 1, 'user'), 'Le propriétaire peut supprimer son propre ticket');
    testThrows(fn () => $service->getTicket($id), RuntimeException::class, 'Un ticket supprimé devient introuvable');

    echo PHP_EOL . "=== Security ===" . PHP_EOL;
    $token = Security::csrfToken();
    testTrue(Security::isValidCsrfToken($token), 'Le jeton CSRF correct est accepté');
    testTrue(!Security::isValidCsrfToken('jeton-invalide'), 'Un jeton CSRF incorrect est refusé');
    testSame('&lt;script&gt;', Security::escape('<script>'), 'Les sorties HTML sont échappées');

    echo PHP_EOL . "Tous les tests hors MySQL sont réussis." . PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, "[ÉCHEC] " . $exception->getMessage() . PHP_EOL);
    exit(1);
}
