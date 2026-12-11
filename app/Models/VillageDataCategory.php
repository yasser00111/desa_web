<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VillageDataCategory extends Model
{
    protected $guarded = ['id'];

    public function records(): HasMany
    {
        return $this->hasMany(VillageDataRecord::class);
    }
}
