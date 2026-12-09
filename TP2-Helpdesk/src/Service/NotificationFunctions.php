<?php

declare(strict_types=1);

require_once __DIR__ . '/../Contract/NotifiableInterface.php';

/** Affiche une notification sans connaître la classe concrète de l'objet reçu. */
function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}
