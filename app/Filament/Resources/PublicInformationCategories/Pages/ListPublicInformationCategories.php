<?php

namespace App\Filament\Resources\PublicInformationCategories\Pages;

use App\Filament\Resources\PublicInformationCategories\PublicInformationCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPublicInformationCategories extends ListRecords
{
    protected static string $resource = PublicInformationCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
