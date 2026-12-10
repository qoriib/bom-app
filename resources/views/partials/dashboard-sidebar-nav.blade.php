<div class="d-flex align-items-center gap-2 px-2 pb-3 mb-3 border-bottom border-secondary">
    <div class="bg-primary text-white rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
        <i class="bi bi-diagram-3 fs-5"></i>
    </div>
    <div class="lh-sm">
        <div class="fw-semibold text-white">BoM Management</div>
        <div class="small text-secondary">SAP Data &amp; Change Flow</div>
    </div>
</div>

@auth
    @php
        $role = auth()->user()->role->value;
        $reviewQueueCount = \App\Models\BomChangeProposal::where('status', \App\Enums\ProposalStatus::SubmittedToReviewer)->count();
        $approvalQueueCount = \App\Models\BomChangeProposal::where('status', \App\Enums\ProposalStatus::SubmittedToApprover)->count();
    @endphp

    <div class="px-2 mb-2 small text-secondary text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">
        Workflow BoM
    </div>

    <ul class="nav nav-pills flex-column gap-1 mb-3">
        <li class="nav-item">
            <a href="{{ route('bom-proposals.index') }}"
               class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-nowrap {{ request()->routeIs('dashboard', 'bom-proposals.*', 'reconciliations.*') ? 'active fw-semibold' : 'text-white-50' }}">
                <i class="bi bi-file-earmark-diff"></i>
                <span>Proposal BoM</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('sap-snapshots.index') }}"
               class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-nowrap {{ request()->routeIs('sap-snapshots.*') ? 'active fw-semibold' : 'text-white-50' }}">
                <i class="bi bi-database-check"></i>
                <span>Snapshot SAP</span>
            </a>
        </li>

        @if (in_array($role, ['reviewer', 'administrator'], true))
            <li class="nav-item">
                <a href="{{ route('reviews.index') }}"
                   class="nav-link d-flex align-items-center justify-content-between gap-2 px-3 py-2 text-nowrap {{ request()->routeIs('reviews.*') ? 'active fw-semibold' : 'text-white-50' }}">
                    <span class="d-flex align-items-center gap-2">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Review Queue</span>
                    </span>
                    @if ($reviewQueueCount > 0)
                        <span class="badge rounded-pill text-bg-warning font-monospace">{{ $reviewQueueCount }}</span>
                    @endif
                </a>
            </li>
        @endif

        @if (in_array($role, ['approver', 'administrator'], true))
            <li class="nav-item">
                <a href="{{ route('approvals.index') }}"
                   class="nav-link d-flex align-items-center justify-content-between gap-2 px-3 py-2 text-nowrap {{ request()->routeIs('approvals.*') ? 'active fw-semibold' : 'text-white-50' }}">
                    <span class="d-flex align-items-center gap-2">
                        <i class="bi bi-patch-check"></i>
                        <span>Approval Queue</span>
                    </span>
                    @if ($approvalQueueCount > 0)
                        <span class="badge rounded-pill text-bg-success font-monospace">{{ $approvalQueueCount }}</span>
                    @endif
                </a>
            </li>
        @endif
    </ul>

    <div class="px-2 pt-3 mb-2 border-top border-secondary small text-secondary text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">
        Master &amp; Admin
    </div>

    <ul class="nav nav-pills flex-column gap-1">
        <li class="nav-item">
            <a href="{{ route('materials.index') }}"
               class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-nowrap {{ request()->routeIs('materials.*') ? 'active fw-semibold' : 'text-white-50' }}">
                <i class="bi bi-box-seam"></i>
                <span>Master Material</span>
            </a>
        </li>

        @if ($role === 'administrator')
            <li class="nav-item">
                <a href="{{ route('users.index') }}"
                   class="nav-link d-flex align-items-center gap-2 px-3 py-2 text-nowrap {{ request()->routeIs('users.*') ? 'active fw-semibold' : 'text-white-50' }}">
                    <i class="bi bi-people"></i>
                    <span>User &amp; Role</span>
                </a>
            </li>
        @endif
    </ul>

    <div class="mt-auto pt-3 border-top border-secondary px-2">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle fs-5 text-secondary"></i>
            <div class="lh-sm text-truncate">
                <div class="small fw-semibold text-white text-truncate">{{ auth()->user()->name }}</div>
                <div class="small text-secondary text-truncate" style="font-size: 0.75rem;">{{ auth()->user()->role->label() }}</div>
            </div>
        </div>
    </div>
@endauth
