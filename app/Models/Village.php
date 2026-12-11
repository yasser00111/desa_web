<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Village extends Model
{
    use Auditable, SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'area_hectares' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_demo' => 'boolean',
        ];
    }

    public function profile(): HasOne
    {
        return $this->hasOne(VillageProfile::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(VillageHistory::class)->orderBy('sort_order');
    }

    public function visions(): HasMany
    {
        return $this->hasMany(VillageVision::class);
    }

    public function missions(): HasMany
    {
        return $this->hasMany(VillageMission::class)->orderBy('sequence_number');
    }

    public function boundaries(): HasMany
    {
        return $this->hasMany(VillageBoundary::class);
    }

    public function officials(): HasMany
    {
        return $this->hasMany(VillageOfficial::class)->orderBy('display_order');
    }

    public function institutions(): HasMany
    {
        return $this->hasMany(VillageInstitution::class);
    }

    public function statistics(): HasMany
    {
        return $this->hasMany(VillageStatistic::class);
    }

    public function populationStatistics(): HasMany
    {
        return $this->hasMany(PopulationStatistic::class);
    }
}
