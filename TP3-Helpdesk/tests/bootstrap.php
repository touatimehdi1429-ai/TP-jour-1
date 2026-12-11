<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

function checkSame(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(
            $message . ' (attendu : ' . var_export($expected, true)
            . ', obtenu : ' . var_export($actual, true) . ')'
        );
    }
    echo "[OK] {$message}" . PHP_EOL;
}

function checkTrue(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
    echo "[OK] {$message}" . PHP_EOL;
}

function checkThrows(callable $operation, string $exceptionClass, string $message): Throwable
{
    try {
        $operation();
    } catch (Throwable $exception) {
        if ($exception instanceof $exceptionClass) {
            echo "[OK] {$message}" . PHP_EOL;
            return $exception;
        }
        throw new RuntimeException(
            $message . ' : exception inattendue ' . get_class($exception),
            previous: $exception
        );
    }

    throw new RuntimeException($message . ' : aucune exception levée.');
}
