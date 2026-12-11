<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CitizenAspiration extends Model
{
    use Auditable, SoftDeletes;

    protected $guarded = ['id'];

    protected $hidden = ['contact_encrypted'];

    protected function casts(): array
    {
        return [
            'contact_encrypted' => 'encrypted',
            'moderated_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }
}
