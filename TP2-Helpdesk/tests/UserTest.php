<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

checkThrows(
    fn() => new User(3, 'Utilisateur direct', 'user@example.com'),
    Error::class,
    'La classe abstraite User ne peut pas être instanciée directement'
);
checkSame('Alice Martin', $client->getName(), 'Le client possède un nom');
checkSame('alice@example.com', $client->getEmail(), 'Le client possède un e-mail');
checkSame('Karim Dupont', $technician->getName(), 'Le technicien possède un nom');
checkSame('karim@example.com', $technician->getEmail(), 'Le technicien possède un e-mail');
checkSame('Client', $client->getRole(), 'Le rôle du client est retourné');
checkSame('Technicien', $technician->getRole(), 'Le rôle du technicien est retourné');
checkSame('Réseau', $technician->getSpeciality(), 'La spécialité du technicien est retournée');
checkTrue($client instanceof User, 'Client hérite de User');
checkTrue($technician instanceof User, 'Technician hérite de User');
checkSame('Alice Martin (Client)', $client->getDisplayName(), 'Le nom affiché comprend le rôle');
checkThrows(fn() => $client->setEmail('pas-une-adresse'), InvalidArgumentException::class, 'Une adresse e-mail invalide est refusée');
