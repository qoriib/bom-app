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
}
