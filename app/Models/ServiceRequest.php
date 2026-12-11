<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceRequest extends Model
{
    use Auditable, SoftDeletes;

    protected $guarded = ['id'];

    protected $hidden = [
        'tracking_pin_hash',
        'applicant_nik_encrypted',
        'applicant_phone_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'applicant_nik_encrypted' => 'encrypted',
            'applicant_phone_encrypted' => 'encrypted',
            'form_payload' => 'array',
            'verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(ServiceRequestFile::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ServiceStatusHistory::class)->orderBy('changed_at');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
