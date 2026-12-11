<?php

namespace App\Filament\Resources\BumdesUnits\Pages;

use App\Filament\Resources\BumdesUnits\BumdesUnitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBumdesUnits extends ListRecords
{
    protected static string $resource = BumdesUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
