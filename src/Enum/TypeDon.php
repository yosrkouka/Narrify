<?php
namespace App\Enum;

class TypeDon
{
    const SOUTIEN_ECRIVAIN = 'soutien_écrivain';
    const AIDE_PERSONNES_DIFFICULTE = 'aide_personnes_difficulté';

    public static function getTypes(): array
    {
        return [
            self::SOUTIEN_ECRIVAIN,
            self::AIDE_PERSONNES_DIFFICULTE,
        ];
    }
}