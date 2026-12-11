<?php

namespace App\Filament\Resources\CompetitionAspects\Pages;

use App\Filament\Resources\CompetitionAspects\CompetitionAspectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompetitionAspects extends ListRecords
{
    protected static string $resource = CompetitionAspectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
