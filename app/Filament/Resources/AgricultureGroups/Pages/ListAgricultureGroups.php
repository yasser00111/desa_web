<?php

namespace App\Filament\Resources\AgricultureGroups\Pages;

use App\Filament\Resources\AgricultureGroups\AgricultureGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAgricultureGroups extends ListRecords
{
    protected static string $resource = AgricultureGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
