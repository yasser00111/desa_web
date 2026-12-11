<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VillageIndexIndicator extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'max_score' => 'decimal:2',
        ];
    }

    public function villageIndex(): BelongsTo
    {
        return $this->belongsTo(VillageIndex::class, 'village_index_id');
    }
}
