<?php

declare(strict_types=1);

echo "===== TESTS DES RELATIONS ENTRE OBJETS =====" . PHP_EOL;
require __DIR__ . '/TicketTest.php';

echo PHP_EOL . "===== TESTS DE L'HÉRITAGE ET DE LA CLASSE ABSTRAITE =====" . PHP_EOL;
require __DIR__ . '/UserTest.php';

echo PHP_EOL . "===== TESTS DES INTERFACES ET DU POLYMORPHISME =====" . PHP_EOL;
require __DIR__ . '/NotificationTest.php';

echo PHP_EOL . "Tous les tests obligatoires du TP2 sont réussis." . PHP_EOL;
