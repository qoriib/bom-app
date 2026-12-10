<?php

namespace App\Enums;

enum WorkflowAction: string
{
    case Submit = 'SUBMIT';
    case ReviewApprove = 'REVIEW_APPROVE';
    case ReviewReject = 'REVIEW_REJECT';
    case Approve = 'APPROVE';
    case ApproveReject = 'APPROVE_REJECT';
    case UploadSapResult = 'UPLOAD_SAP_RESULT';
    case MarkMatched = 'MARK_MATCHED';
    case MarkMismatch = 'MARK_MISMATCH';
    case SendToActivation = 'SEND_TO_ACTIVATION';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
