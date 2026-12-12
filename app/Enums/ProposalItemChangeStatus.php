<?php

namespace App\Enums;

enum ProposalItemChangeStatus: string
{
    case NoChange = 'NO_CHANGE';
    case Change = 'CHANGE';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::NoChange => 'Tidak Berubah',
            self::Change => 'Berubah',
        };
    }
}
