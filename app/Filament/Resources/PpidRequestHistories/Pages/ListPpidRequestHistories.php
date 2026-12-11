<?php

namespace App\Filament\Resources\PpidRequestHistories\Pages;

use App\Filament\Resources\PpidRequestHistories\PpidRequestHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPpidRequestHistories extends ListRecords
{
    protected static string $resource = PpidRequestHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
