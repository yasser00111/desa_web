<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompetitionAspect extends Model
{
    protected $guarded = ['id'];

    public function indicators(): HasMany
    {
        return $this->hasMany(CompetitionIndicator::class)->orderBy('sort_order');
    }
}
