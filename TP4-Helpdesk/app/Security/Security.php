<?php

declare(strict_types=1);

namespace App\Security;

use App\Entities\Ticket;

final class Security
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.use_strict_mode', '1');
        session_start();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    public static function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            self::startSession();
        }
        return (string) $_SESSION['csrf_token'];
    }

    public static function isValidCsrfToken(mixed $token): bool
    {
        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && is_string($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function requireValidCsrfToken(mixed $token): void
    {
        if (!self::isValidCsrfToken($token)) {
            http_response_code(403);
            exit('Requête non autorisée. Actualisez le formulaire et réessayez.');
        }
    }

    public static function requireAuthentication(): void
    {
        if (empty($_SESSION['user']) || !is_array($_SESSION['user'])) {
            header('Location: login.php');
            exit;
        }
    }

    /** Règle de lecture : un utilisateur voit ses tickets, tech/admin voient la liste globale. */
    public static function canViewTicket(array $user, Ticket $ticket): bool
    {
        if (in_array($user['role'] ?? '', ['technician', 'admin'], true)) {
            return true;
        }
        return ($user['role'] ?? '') === 'user'
            && (int) ($user['id'] ?? 0) === $ticket->getUserId();
    }

    public static function escape(string|int|null $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
