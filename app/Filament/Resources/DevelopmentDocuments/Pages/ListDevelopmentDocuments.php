<?php

namespace App\Filament\Resources\DevelopmentDocuments\Pages;

use App\Filament\Resources\DevelopmentDocuments\DevelopmentDocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDevelopmentDocuments extends ListRecords
{
    protected static string $resource = DevelopmentDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
