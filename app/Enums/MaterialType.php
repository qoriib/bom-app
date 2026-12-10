<?php

namespace App\Enums;

enum MaterialType: string
{
    case Fg = 'FG';
    case Bulk = 'BULK';
    case Component = 'COMPONENT';
    case Other = 'OTHER';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
