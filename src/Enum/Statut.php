<?php
namespace App\Enum;

class Statut
{
    const A_VENIR = 'à venir';
    const EN_COURS = 'en cours';
    const TERMINE = 'terminé';
    const ANNULE = 'annulé';

    public static function getStatuts(): array
    {
        return [
            self::A_VENIR,
            self::EN_COURS,
            self::TERMINE,
            self::ANNULE,
        ];
    }
}