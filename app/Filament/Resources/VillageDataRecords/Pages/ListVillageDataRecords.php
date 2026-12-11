<?php

namespace App\Filament\Resources\VillageDataRecords\Pages;

use App\Filament\Resources\VillageDataRecords\VillageDataRecordResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageDataRecords extends ListRecords
{
    protected static string $resource = VillageDataRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
