<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class MapBoundary extends Model
{
    use Auditable;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'geojson_coordinates' => 'array',
            'fill_opacity' => 'decimal:2',
            'is_active' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }
}
