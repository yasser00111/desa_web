<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgricultureGroup extends Model
{
    use Auditable;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_demo' => 'boolean'];
    }

    public function commodities(): HasMany
    {
        return $this->hasMany(AgricultureCommodity::class);
    }
}
