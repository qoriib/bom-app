@props(['status'])

@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $label = $status instanceof \App\Enums\ProposalStatus
        ? $status->label()
        : (\App\Enums\ProposalStatus::tryFrom($value)?->label() ?? $value);

    $badgeClass = match ($value) {
        'DRAFT' => 'text-bg-secondary',
        'SUBMITTED_TO_REVIEWER' => 'text-bg-warning',
        'REVISION_NEEDED' => 'text-bg-danger',
        'SUBMITTED_TO_APPROVER' => 'text-bg-primary',
        'APPROVED' => 'text-bg-info',
        'SAP_RECONCILIATION_PENDING' => 'text-bg-dark',
        'SAP_MISMATCH' => 'text-bg-danger',
        'READY_FOR_ACTIVATION' => 'text-bg-success',
        'COMPLETED' => 'text-bg-success',
        default => 'text-bg-secondary',
    };
@endphp

<span {{ $attributes->merge(['class' => "badge {$badgeClass}"]) }}>
    {{ $label }}
</span>
