<?php
namespace App\Enum;

class StatutDon
{
    const EN_COURS = 'en_cours';
    const TERMINE = 'terminé';
    const ANNULE = 'annulé';

    public static function getStatuts(): array
    {
        return [
            self::EN_COURS,
            self::TERMINE,
            self::ANNULE,
        ];
    }
}