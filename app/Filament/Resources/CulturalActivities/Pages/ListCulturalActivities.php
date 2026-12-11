<?php

namespace App\Filament\Resources\CulturalActivities\Pages;

use App\Filament\Resources\CulturalActivities\CulturalActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCulturalActivities extends ListRecords
{
    protected static string $resource = CulturalActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
