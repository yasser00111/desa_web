<?php

namespace App\Filament\Resources\VillageGroups\Pages;

use App\Filament\Resources\VillageGroups\VillageGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageGroups extends ListRecords
{
    protected static string $resource = VillageGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
