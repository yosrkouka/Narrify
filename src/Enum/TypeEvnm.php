<?php

namespace App\Enum;

class TypeEvnm
{
    const COSPLAY = 'cosplay';
    const SALON_LIVRE = 'salon_livre';

    public static function getTypes(): array
    {
        return [
            self::COSPLAY,
            self::SALON_LIVRE,
        ];
    }
}