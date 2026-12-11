<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bumdes extends Model
{
    use Auditable;

    protected $table = 'bumdes';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'capital_amount' => 'decimal:2',
            'annual_revenue' => 'decimal:2',
            'pad_contribution' => 'decimal:2',
            'is_demo' => 'boolean',
        ];
    }

    public function units(): HasMany
    {
        return $this->hasMany(BumdesUnit::class, 'bumdes_id');
    }
}
