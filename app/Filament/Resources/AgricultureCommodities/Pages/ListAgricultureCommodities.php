<?php

namespace App\Filament\Resources\AgricultureCommodities\Pages;

use App\Filament\Resources\AgricultureCommodities\AgricultureCommodityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAgricultureCommodities extends ListRecords
{
    protected static string $resource = AgricultureCommodityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
