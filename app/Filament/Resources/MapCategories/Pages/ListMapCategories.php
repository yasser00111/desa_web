<?php

namespace App\Filament\Resources\MapCategories\Pages;

use App\Filament\Resources\MapCategories\MapCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMapCategories extends ListRecords
{
    protected static string $resource = MapCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
