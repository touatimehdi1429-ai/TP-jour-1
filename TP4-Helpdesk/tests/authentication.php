<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

try {
    $pdo = Database::getConnection();
    $email = 'auth_' . bin2hex(random_bytes(5)) . '@example.test';
    $password = 'AuthenticationTest123!';
    $statement = $pdo->prepare('INSERT INTO users (firstname, lastname, email, password, role) VALUES (:first, :last, :email, :password, \'user\')');
    $statement->execute(['first' => 'Test', 'last' => 'Auth', 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT)]);
    $userId = (int) $pdo->lastInsertId();

    $auth = new AuthService(new UserRepository($pdo));
    testSame($userId, $auth->authenticate($email, $password)['id'] ?? null, 'Connexion valide');
    testSame(null, $auth->authenticate($email, 'mauvais-mot-de-passe'), 'Mot de passe incorrect refusé');
    testSame(null, $auth->authenticate('absent@example.test', $password), 'E-mail inconnu refusé');

    $deleteUser = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $deleteUser->execute(['id' => $userId]);
    echo "Tests authentification MySQL terminés." . PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, "[ÉCHEC authentification MySQL] " . $exception->getMessage() . PHP_EOL);
    exit(1);
}
