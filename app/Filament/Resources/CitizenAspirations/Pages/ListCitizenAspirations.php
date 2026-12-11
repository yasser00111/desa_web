<?php

namespace App\Filament\Resources\CitizenAspirations\Pages;

use App\Filament\Resources\CitizenAspirations\CitizenAspirationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCitizenAspirations extends ListRecords
{
    protected static string $resource = CitizenAspirationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
