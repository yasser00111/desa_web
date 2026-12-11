<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VillageMeeting extends Model
{
    use Auditable;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
            'registration_open' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    public function participants(): HasMany
    {
        return $this->hasMany(MeetingParticipant::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(MeetingDocument::class);
    }
}
