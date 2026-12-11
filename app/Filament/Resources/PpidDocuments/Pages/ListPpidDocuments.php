<?php

namespace App\Filament\Resources\PpidDocuments\Pages;

use App\Filament\Resources\PpidDocuments\PpidDocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPpidDocuments extends ListRecords
{
    protected static string $resource = PpidDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
