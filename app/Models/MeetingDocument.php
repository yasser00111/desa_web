<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingDocument extends Model
{
    protected $guarded = ['id'];

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(VillageMeeting::class, 'village_meeting_id');
    }
}
