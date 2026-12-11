<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Complaint extends Model
{
    use Auditable, SoftDeletes;

    protected $guarded = ['id'];

    protected $hidden = [
        'tracking_pin_hash',
        'reporter_contact_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'reporter_contact_encrypted' => 'encrypted',
            'is_anonymous' => 'boolean',
        ];
    }

    public function responses(): HasMany
    {
        return $this->hasMany(ComplaintResponse::class)->orderBy('responded_at');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
