<?php

namespace App\Filament\Resources\MapLocations\Pages;

use App\Filament\Resources\MapLocations\MapLocationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMapLocations extends ListRecords
{
    protected static string $resource = MapLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
