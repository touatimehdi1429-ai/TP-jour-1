<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/bootstrap.php';

use App\Controllers\AuthController;
use App\Database\Database;
use App\Repositories\UserRepository;
use App\Security\Security;

Security::startSession();
if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::requireValidCsrfToken($_POST['csrf_token'] ?? null);
    $email = is_string($_POST['email'] ?? null) ? $_POST['email'] : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    try {
        $controller = new AuthController(new \App\Services\AuthService(new UserRepository(Database::getConnection())));
        $user = $controller->login($email, $password);
        if ($user === null) {
            $error = 'Adresse e-mail ou mot de passe incorrect.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: index.php');
            exit;
        }
    } catch (Throwable $exception) {
        error_log('Helpdesk login error: ' . $exception->getMessage());
        $error = 'Connexion indisponible. Vérifiez la configuration MySQL.';
    }
}

$csrfToken = Security::csrfToken();
require dirname(__DIR__) . '/templates/auth/login.php';
