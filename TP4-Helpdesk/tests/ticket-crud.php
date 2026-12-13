<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use App\Database\Database;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

try {
    $pdo = Database::getConnection();
    testTrue($pdo === Database::getConnection(), 'PDO réutilise la même connexion');
    $email = 'crud_' . bin2hex(random_bytes(5)) . '@example.test';
    $insertUser = $pdo->prepare('INSERT INTO users (firstname, lastname, email, password, role) VALUES (:first, :last, :email, :password, \'user\')');
    $insertUser->execute(['first' => 'Test', 'last' => 'CRUD', 'email' => $email, 'password' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT)]);
    $userId = (int) $pdo->lastInsertId();

    // La contrainte UNIQUE doit refuser un deuxième utilisateur avec le même e-mail.
    try {
        $duplicate = $pdo->prepare("INSERT INTO users (firstname, lastname, email, password, role) VALUES (:first, :last, :email, :password, 'user')");
        $duplicate->execute(['first' => 'Autre', 'last' => 'Compte', 'email' => $email, 'password' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT)]);
        throw new RuntimeException('La contrainte UNIQUE sur users.email aurait dû refuser le doublon.');
    } catch (PDOException) {
        testTrue(true, 'La contrainte UNIQUE refuse un e-mail dupliqué');
    }

    // La clé étrangère doit refuser un ticket rattaché à un utilisateur absent.
    try {
        $orphan = $pdo->prepare("INSERT INTO tickets (title, description, priority, status, user_id) VALUES (:title, :description, 'normal', 'open', :user_id)");
        $orphan->execute(['title' => 'Ticket orphelin', 'description' => 'Description du ticket orphelin.', 'user_id' => 4294967295]);
        throw new RuntimeException('La clé étrangère aurait dû refuser un utilisateur inexistant.');
    } catch (PDOException) {
        testTrue(true, 'La clé étrangère bloque un ticket sans utilisateur existant');
    }

    $users = new UserRepository($pdo);
    $tickets = new TicketRepository($pdo);
    $service = new TicketService($tickets, $users);
    $rawTitle = "Erreur SQL : ' OR 1=1 --";
    $ticketId = $service->createTicket($rawTitle, 'Description de test suffisamment détaillée.', 'normal', $userId);
    testTrue($ticketId > 0, 'INSERT crée un ticket');
    testSame($rawTitle, $tickets->findById($ticketId)?->getTitle(), 'SELECT retrouve le titre contenant une apostrophe et du texte de test SQL');
    $ticket = $tickets->findById($ticketId);
    if ($ticket === null) { throw new RuntimeException('Ticket absent après insertion.'); }
    $ticket->updateDetails('Titre CRUD modifié', 'Description modifiée suffisamment détaillée.', 'high');
    testTrue($tickets->update($ticket), 'UPDATE modifie le ticket');
    testSame('high', $tickets->findById($ticketId)?->getPriority(), 'La priorité modifiée est enregistrée');
    testSame(1, count($tickets->findByUserId($userId)), 'La recherche par utilisateur fonctionne');
    testTrue($tickets->delete($ticketId), 'DELETE supprime le ticket');
    testSame(null, $tickets->findById($ticketId), 'Le ticket supprimé ne peut plus être retrouvé');
    testSame(null, $tickets->findById(2147483000), 'Un identifiant inexistant retourne null');

    $deleteUser = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $deleteUser->execute(['id' => $userId]);
    echo "Tests CRUD MySQL terminés." . PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, "[ÉCHEC CRUD MySQL] " . $exception->getMessage() . PHP_EOL);
    exit(1);
}
