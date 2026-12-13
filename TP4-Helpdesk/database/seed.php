<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/bootstrap.php';

use App\Database\Database;

$email = trim((string) getenv('HELPDESK_SEED_EMAIL'));
$password = (string) getenv('HELPDESK_SEED_PASSWORD');
$firstName = trim((string) (getenv('HELPDESK_SEED_FIRSTNAME') ?: 'Alice'));
$lastName = trim((string) (getenv('HELPDESK_SEED_LASTNAME') ?: 'Martin'));
$role = trim((string) (getenv('HELPDESK_SEED_ROLE') ?: 'user'));

if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($password) < 12 || !in_array($role, ['user', 'technician', 'admin'], true)) {
    fwrite(STDERR, "Définissez HELPDESK_SEED_EMAIL avec un e-mail valide et HELPDESK_SEED_PASSWORD (12 caractères minimum).\n");
    exit(1);
}

try {
    $pdo = Database::getConnection();
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = 'INSERT INTO users (firstname, lastname, email, password, role)
            VALUES (:firstname, :lastname, :email, :password, :role)
            ON DUPLICATE KEY UPDATE firstname = VALUES(firstname), lastname = VALUES(lastname), password = VALUES(password), role = VALUES(role)';
    $statement = $pdo->prepare($sql);
    $statement->execute([
        'firstname' => $firstName,
        'lastname' => $lastName,
        'email' => $email,
        'password' => $hash,
        'role' => $role,
    ]);

    echo "Utilisateur de test prêt : {$email} (rôle : {$role})\n";
    echo "Le mot de passe n'est pas affiché et n'est pas enregistré dans le dépôt.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, $exception->getMessage() . PHP_EOL);
    exit(1);
}
