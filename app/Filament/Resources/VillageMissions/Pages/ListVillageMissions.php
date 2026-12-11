<?php

namespace App\Filament\Resources\VillageMissions\Pages;

use App\Filament\Resources\VillageMissions\VillageMissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageMissions extends ListRecords
{
    protected static string $resource = VillageMissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
