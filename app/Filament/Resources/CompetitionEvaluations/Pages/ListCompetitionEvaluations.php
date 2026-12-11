<?php

namespace App\Filament\Resources\CompetitionEvaluations\Pages;

use App\Filament\Resources\CompetitionEvaluations\CompetitionEvaluationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompetitionEvaluations extends ListRecords
{
    protected static string $resource = CompetitionEvaluationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
