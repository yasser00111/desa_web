<?php

namespace App\Filament\Resources\VillageMeetings\Pages;

use App\Filament\Resources\VillageMeetings\VillageMeetingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageMeetings extends ListRecords
{
    protected static string $resource = VillageMeetingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
