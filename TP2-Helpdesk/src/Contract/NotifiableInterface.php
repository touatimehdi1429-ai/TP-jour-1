<?php

declare(strict_types=1);

/** Contrat commun aux objets capables de produire un message de notification. */
interface NotifiableInterface
{
    public function getNotificationMessage(): string;
}
