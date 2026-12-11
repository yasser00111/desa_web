<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PpidRequest extends Model
{
    use Auditable, SoftDeletes;

    protected $guarded = ['id'];

    protected $hidden = [
        'tracking_pin_hash',
        'applicant_contact_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'applicant_contact_encrypted' => 'encrypted',
        ];
    }

    public function histories(): HasMany
    {
        return $this->hasMany(PpidRequestHistory::class)->orderBy('recorded_at');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
