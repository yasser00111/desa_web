<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PublicInformationCategory extends Model
{
    protected $guarded = ['id'];

    public function documents(): HasMany
    {
        return $this->hasMany(PpidDocument::class);
    }
}
