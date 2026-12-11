<?php

namespace App\Filament\Resources\MeetingParticipants\Pages;

use App\Filament\Resources\MeetingParticipants\MeetingParticipantResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMeetingParticipants extends ListRecords
{
    protected static string $resource = MeetingParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
