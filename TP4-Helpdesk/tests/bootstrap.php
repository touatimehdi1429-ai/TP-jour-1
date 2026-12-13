<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/bootstrap.php';

function testSame(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($message . ' (attendu : ' . var_export($expected, true)
            . ', obtenu : ' . var_export($actual, true) . ')');
    }
    echo "[OK] {$message}" . PHP_EOL;
}

function testTrue(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
    echo "[OK] {$message}" . PHP_EOL;
}

function testThrows(callable $callback, string $class, string $message): void
{
    try {
        $callback();
    } catch (Throwable $exception) {
        if ($exception instanceof $class) {
            echo "[OK] {$message}" . PHP_EOL;
            return;
        }
        throw new RuntimeException($message . ' (exception inattendue : ' . get_class($exception) . ')', 0, $exception);
    }
    throw new RuntimeException($message . ' (aucune exception levée)');
}
