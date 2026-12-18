<?php

namespace App\Enums;

enum VirtualPlatform: string
{
    case MyWhoosh = 'mywhoosh';
    case Zwift = 'zwift';
    case Rouvy = 'rouvy';
    case TrainerRoad = 'trainerroad';
    case Bkool = 'bkool';
    case Kinomap = 'kinomap';
    case FulGaz = 'fulgaz';
    case WahooX = 'wahoo-x';
    case Altro = 'altro';

    public function label(): string
    {
        return match ($this) {
            self::MyWhoosh => 'MyWhoosh',
            self::Zwift => 'Zwift',
            self::Rouvy => 'Rouvy',
            self::TrainerRoad => 'TrainerRoad',
            self::Bkool => 'BKOOL',
            self::Kinomap => 'Kinomap',
            self::FulGaz => 'FulGaz',
            self::WahooX => 'Wahoo X',
            self::Altro => 'Altro',
        };
    }
}
