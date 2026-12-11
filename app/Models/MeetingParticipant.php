<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingParticipant extends Model
{
    protected $guarded = ['id'];

    protected $hidden = ['contact_encrypted'];

    protected function casts(): array
    {
        return ['contact_encrypted' => 'encrypted'];
    }

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(VillageMeeting::class, 'village_meeting_id');
    }
}
