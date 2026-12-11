<?php

namespace App\Filament\Resources\ComplaintResponses\Pages;

use App\Filament\Resources\ComplaintResponses\ComplaintResponseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListComplaintResponses extends ListRecords
{
    protected static string $resource = ComplaintResponseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
