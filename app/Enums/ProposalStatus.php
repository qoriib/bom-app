<?php

namespace App\Enums;

enum ProposalStatus: string
{
    case Draft = 'DRAFT';
    case SubmittedToReviewer = 'SUBMITTED_TO_REVIEWER';
    case RevisionNeeded = 'REVISION_NEEDED';
    case SubmittedToApprover = 'SUBMITTED_TO_APPROVER';
    case Approved = 'APPROVED';
    case SapReconciliationPending = 'SAP_RECONCILIATION_PENDING';
    case SapMismatch = 'SAP_MISMATCH';
    case ReadyForActivation = 'READY_FOR_ACTIVATION';
    case Completed = 'COMPLETED';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
