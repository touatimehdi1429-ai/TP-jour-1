<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/bootstrap.php';

use App\Controllers\TicketController;
use App\Database\Database;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Security\Security;
use App\Services\TicketService;

Security::startSession();
Security::requireAuthentication();
$currentUser = $_SESSION['user'];
$error = null;
$success = null;

try {
    $pdo = Database::getConnection();
    $users = new UserRepository($pdo);
    $tickets = new TicketRepository($pdo);
    $service = new TicketService($tickets, $users);
    $controller = new TicketController($service);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        Security::requireValidCsrfToken($_POST['csrf_token'] ?? null);
        $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';

        try {
            if ($action === 'create') {
                $id = $controller->create(
                    is_string($_POST['title'] ?? null) ? $_POST['title'] : '',
                    is_string($_POST['description'] ?? null) ? $_POST['description'] : '',
                    is_string($_POST['priority'] ?? null) ? $_POST['priority'] : 'normal',
                    $currentUser
                );
                $success = 'Ticket #' . $id . ' créé avec succès.';
            } elseif ($action === 'update') {
                $status = is_string($_POST['status'] ?? null) ? $_POST['status'] : null;
                $updated = $controller->update(
                    filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0,
                    is_string($_POST['title'] ?? null) ? $_POST['title'] : '',
                    is_string($_POST['description'] ?? null) ? $_POST['description'] : '',
                    is_string($_POST['priority'] ?? null) ? $_POST['priority'] : '',
                    $status,
                    $currentUser
                );
                $success = $updated ? 'Ticket modifié.' : 'Aucune modification effectuée.';
            } elseif ($action === 'delete') {
                $deleted = $controller->delete(filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0, $currentUser);
                $success = $deleted ? 'Ticket supprimé.' : 'Le ticket n’a pas été supprimé.';
            } else {
                http_response_code(400);
                throw new InvalidArgumentException('Action inconnue.');
            }
        } catch (InvalidArgumentException | DomainException $exception) {
            $error = $exception->getMessage();
        } catch (RuntimeException $exception) {
            if (str_starts_with($exception->getMessage(), 'Ticket introuvable')) {
                $error = $exception->getMessage();
            } else {
                error_log('Helpdesk operation error: ' . $exception->getMessage());
                $error = 'Une erreur est survenue pendant cette opération.';
            }
        } catch (Throwable $exception) {
            error_log('Helpdesk operation error: ' . $exception->getMessage());
            $error = 'Une erreur est survenue pendant cette opération.';
        }
    }

    $ticketList = $controller->index($currentUser);
} catch (Throwable $exception) {
    error_log('Helpdesk application error: ' . $exception->getMessage());
    $ticketList = [];
    $error = 'Le service Helpdesk est indisponible. Vérifiez MySQL et la configuration .env.';
}

$csrfToken = Security::csrfToken();
require dirname(__DIR__) . '/templates/tickets/index.php';
