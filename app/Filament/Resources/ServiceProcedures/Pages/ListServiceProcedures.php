<?php

namespace App\Filament\Resources\ServiceProcedures\Pages;

use App\Filament\Resources\ServiceProcedures\ServiceProcedureResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServiceProcedures extends ListRecords
{
    protected static string $resource = ServiceProcedureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
