<?php

namespace App\Filament\Resources\VillageVisions\Pages;

use App\Filament\Resources\VillageVisions\VillageVisionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageVisions extends ListRecords
{
    protected static string $resource = VillageVisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
