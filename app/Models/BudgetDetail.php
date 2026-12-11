<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetDetail extends Model
{
    use Auditable, SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'budget_amount' => 'decimal:2',
            'is_demo' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BudgetCategory::class, 'budget_category_id');
    }

    public function fundingSource(): BelongsTo
    {
        return $this->belongsTo(BudgetFundingSource::class, 'budget_funding_source_id');
    }

    public function realizations(): HasMany
    {
        return $this->hasMany(BudgetRealization::class);
    }
}
