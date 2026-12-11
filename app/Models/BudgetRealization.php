<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetRealization extends Model
{
    use Auditable;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'realization_date' => 'date',
            'amount' => 'decimal:2',
            'is_demo' => 'boolean',
        ];
    }

    public function detail(): BelongsTo
    {
        return $this->belongsTo(BudgetDetail::class, 'budget_detail_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
