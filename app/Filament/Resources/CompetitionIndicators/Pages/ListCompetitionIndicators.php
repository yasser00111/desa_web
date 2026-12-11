<?php

namespace App\Filament\Resources\CompetitionIndicators\Pages;

use App\Filament\Resources\CompetitionIndicators\CompetitionIndicatorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompetitionIndicators extends ListRecords
{
    protected static string $resource = CompetitionIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
