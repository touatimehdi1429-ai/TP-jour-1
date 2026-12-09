<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

$users = [$client, $technician];
foreach ($users as $user) {
    echo $user->getDisplayName() . PHP_EOL;
    echo 'ID : ' . $user->getId() . PHP_EOL;
    echo 'E-mail : ' . $user->getEmail() . PHP_EOL;
    if ($user instanceof Technician) {
        echo 'Spécialité : ' . $user->getSpeciality() . PHP_EOL;
    }
    echo PHP_EOL;
}
