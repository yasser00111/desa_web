<?php

namespace App\Filament\Resources\PotentialCategories\Pages;

use App\Filament\Resources\PotentialCategories\PotentialCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPotentialCategories extends ListRecords
{
    protected static string $resource = PotentialCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
