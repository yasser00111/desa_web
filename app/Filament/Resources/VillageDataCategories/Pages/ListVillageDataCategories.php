<?php

namespace App\Filament\Resources\VillageDataCategories\Pages;

use App\Filament\Resources\VillageDataCategories\VillageDataCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageDataCategories extends ListRecords
{
    protected static string $resource = VillageDataCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
