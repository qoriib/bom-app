<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\WorkflowAction;
use Database\Factories\BomWorkflowHistoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'bom_change_proposal_id',
    'actor_id',
    'actor_role',
    'action',
    'comment',
    'created_at',
])]
class BomWorkflowHistory extends Model
{
    /** @use HasFactory<BomWorkflowHistoryFactory> */
    use HasFactory;

    public const ?string UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'actor_role' => UserRole::class,
            'action' => WorkflowAction::class,
            'created_at' => 'datetime',
        ];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(BomChangeProposal::class, 'bom_change_proposal_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
