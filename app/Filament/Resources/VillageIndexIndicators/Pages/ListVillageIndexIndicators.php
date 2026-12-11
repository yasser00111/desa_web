<?php

namespace App\Filament\Resources\VillageIndexIndicators\Pages;

use App\Filament\Resources\VillageIndexIndicators\VillageIndexIndicatorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageIndexIndicators extends ListRecords
{
    protected static string $resource = VillageIndexIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
