<?php

namespace App\Filament\Resources\ServiceStatusHistories\Pages;

use App\Filament\Resources\ServiceStatusHistories\ServiceStatusHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServiceStatusHistories extends ListRecords
{
    protected static string $resource = ServiceStatusHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
