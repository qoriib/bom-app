<?php

namespace App\Enums;

enum UserRole: string
{
    case Administrator = 'administrator';
    case Reviewer = 'reviewer';
    case Approver = 'approver';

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
            self::Administrator => 'Administrator',
            self::Reviewer => 'Reviewer',
            self::Approver => 'Approver (Head of SC)',
        };
    }
}
