<?php

namespace App\Filament\Resources\DevelopmentProjects\Pages;

use App\Filament\Resources\DevelopmentProjects\DevelopmentProjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDevelopmentProjects extends ListRecords
{
    protected static string $resource = DevelopmentProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
