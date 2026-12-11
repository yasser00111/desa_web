<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DevelopmentPhoto extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'taken_at' => 'date',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(DevelopmentProject::class, 'development_project_id');
    }
}
