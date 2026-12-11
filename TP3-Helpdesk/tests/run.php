<?php

declare(strict_types=1);

echo "===== TESTS DU REPOSITORY =====" . PHP_EOL;
require __DIR__ . '/RepositoryTest.php';

echo PHP_EOL . "===== TESTS DU SERVICE METIER =====" . PHP_EOL;
require __DIR__ . '/TicketServiceTest.php';

echo PHP_EOL . "===== TESTS DU CONTROLEUR =====" . PHP_EOL;
require __DIR__ . '/ControllerTest.php';

echo PHP_EOL . "Tous les tests obligatoires du TP3 sont réussis." . PHP_EOL;
