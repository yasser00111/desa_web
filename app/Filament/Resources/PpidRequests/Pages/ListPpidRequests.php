<?php

namespace App\Filament\Resources\PpidRequests\Pages;

use App\Filament\Resources\PpidRequests\PpidRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPpidRequests extends ListRecords
{
    protected static string $resource = PpidRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
