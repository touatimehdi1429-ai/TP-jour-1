<?php

declare(strict_types=1);

namespace App\Entities;

use InvalidArgumentException;

/** Profil utilisateur chargé de traiter les incidents. */
class Technician extends User
{
    private string $speciality;

    public function __construct(int $id, string $name, string $email, string $speciality)
    {
        parent::__construct($id, $name, $email);
        $this->setSpeciality($speciality);
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function setSpeciality(string $speciality): void
    {
        $speciality = trim($speciality);
        if ($speciality === '') {
            throw new InvalidArgumentException('La spécialité du technicien est obligatoire.');
        }

        $this->speciality = $speciality;
    }

    public function getRole(): string
    {
        return 'Technicien';
    }
}
