<?php

namespace App\Enums;

enum SapSourceType: string
{
    case SapInitial = 'SAP_INITIAL';
    case SapUpdated = 'SAP_UPDATED';
    case SapVerified = 'SAP_VERIFIED';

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
            self::SapInitial => 'SAP Baseline (Awal)',
            self::SapUpdated => 'SAP Update (Terbaru)',
            self::SapVerified => 'SAP Terverifikasi',
        };
    }
}
