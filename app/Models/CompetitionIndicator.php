<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CompetitionIndicator extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['requires_external_verification' => 'boolean'];
    }

    public function aspect(): BelongsTo
    {
        return $this->belongsTo(CompetitionAspect::class, 'competition_aspect_id');
    }

    public function evaluation(): HasOne
    {
        return $this->hasOne(CompetitionEvaluation::class);
    }
}
