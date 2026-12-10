<?php

namespace App\Models;

use App\Enums\MaterialType;
use Database\Factories\MaterialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['material_code', 'material_number', 'material_type', 'base_uom'])]
class Material extends Model
{
    /** @use HasFactory<MaterialFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'material_type' => MaterialType::class,
        ];
    }

    public function bomSnapshots(): HasMany
    {
        return $this->hasMany(SapBomSnapshot::class, 'material_id');
    }

    public function snapshotItems(): HasMany
    {
        return $this->hasMany(SapBomSnapshotItem::class, 'component_id');
    }

    public function proposalItems(): HasMany
    {
        return $this->hasMany(BomProposalItem::class, 'component_id');
    }

    public function comparisonLogs(): HasMany
    {
        return $this->hasMany(BomComparisonLog::class, 'component_id');
    }
}
