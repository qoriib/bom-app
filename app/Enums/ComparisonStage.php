<?php

namespace App\Enums;

enum ComparisonStage: string
{
    case ProposalVsBase = 'PROPOSAL_VS_BASE';
    case SapActualVsProposal = 'SAP_ACTUAL_VS_PROPOSAL';
    case SapActualVsBase = 'SAP_ACTUAL_VS_BASE';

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
            self::ProposalVsBase => 'Tabel 1 vs Tabel 2',
            self::SapActualVsProposal => 'Tabel 2 vs Tabel 3',
            self::SapActualVsBase => 'Tabel 1 vs Tabel 3',
        };
    }
}
