<?php

namespace App\Filament\Resources\ExternalServiceLinks\Pages;

use App\Filament\Resources\ExternalServiceLinks\ExternalServiceLinkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExternalServiceLinks extends ListRecords
{
    protected static string $resource = ExternalServiceLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
