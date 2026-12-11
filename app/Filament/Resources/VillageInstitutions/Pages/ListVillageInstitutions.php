<?php

namespace App\Filament\Resources\VillageInstitutions\Pages;

use App\Filament\Resources\VillageInstitutions\VillageInstitutionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageInstitutions extends ListRecords
{
    protected static string $resource = VillageInstitutionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
