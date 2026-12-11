<?php

namespace App\Filament\Resources\ServiceRequestFiles\Pages;

use App\Filament\Resources\ServiceRequestFiles\ServiceRequestFileResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServiceRequestFiles extends ListRecords
{
    protected static string $resource = ServiceRequestFileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
