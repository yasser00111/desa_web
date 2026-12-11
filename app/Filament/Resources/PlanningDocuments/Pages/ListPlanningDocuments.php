<?php

namespace App\Filament\Resources\PlanningDocuments\Pages;

use App\Filament\Resources\PlanningDocuments\PlanningDocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPlanningDocuments extends ListRecords
{
    protected static string $resource = PlanningDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
