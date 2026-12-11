<?php

namespace App\Filament\Resources\MapBoundaries\Pages;

use App\Filament\Resources\MapBoundaries\MapBoundaryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMapBoundaries extends ListRecords
{
    protected static string $resource = MapBoundaryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
