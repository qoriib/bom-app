<?php

namespace App\Enums;

enum UserRole: string
{
    case Requester = 'requester';
    case Reviewer = 'reviewer';
    case Approver = 'approver';
    case Administrator = 'administrator';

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
            self::Requester => 'Requester (PPIC)',
            self::Reviewer => 'Reviewer',
            self::Approver => 'Approver',
            self::Administrator => 'Administrator',
        };
    }
}
