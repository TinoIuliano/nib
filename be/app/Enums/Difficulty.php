<?php

namespace App\Enums;

enum Difficulty: string
{
    case Relax = 'relax';
    case Facile = 'facile';
    case Medio = 'medio';
    case Alto = 'alto';

    public function label(): string
    {
        return match ($this) {
            self::Relax => 'Relax',
            self::Facile => 'Facile',
            self::Medio => 'Medio',
            self::Alto => 'Alto',
        };
    }
}
