<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DevelopmentProject extends Model
{
    use Auditable, SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'budget_amount' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_demo' => 'boolean',
        ];
    }

    public function progressLogs(): HasMany
    {
        return $this->hasMany(DevelopmentProgress::class)->orderByDesc('report_date');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(DevelopmentDocument::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(DevelopmentPhoto::class);
    }
}
