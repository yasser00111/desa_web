<?php

namespace App\Filament\Resources\PublicSurveys\Pages;

use App\Filament\Resources\PublicSurveys\PublicSurveyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPublicSurveys extends ListRecords
{
    protected static string $resource = PublicSurveyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
