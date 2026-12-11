<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VillageIndex extends Model
{
    use Auditable;

    protected $table = 'village_indexes';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:4',
            'iks_score' => 'decimal:4',
            'ike_score' => 'decimal:4',
            'ikl_score' => 'decimal:4',
            'is_demo' => 'boolean',
        ];
    }

    public function indicators(): HasMany
    {
        return $this->hasMany(VillageIndexIndicator::class, 'village_index_id');
    }
}
