<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    public function uploadedSnapshots(): HasMany
    {
        return $this->hasMany(SapBomSnapshot::class, 'uploaded_by');
    }

    public function createdProposals(): HasMany
    {
        return $this->hasMany(BomChangeProposal::class, 'created_by');
    }

    public function reviewedProposals(): HasMany
    {
        return $this->hasMany(BomChangeProposal::class, 'reviewed_by');
    }

    public function approvedProposals(): HasMany
    {
        return $this->hasMany(BomChangeProposal::class, 'approved_by');
    }

    public function comparisonLogs(): HasMany
    {
        return $this->hasMany(BomComparisonLog::class, 'created_by');
    }

    public function workflowHistories(): HasMany
    {
        return $this->hasMany(BomWorkflowHistory::class, 'actor_id');
    }
}
