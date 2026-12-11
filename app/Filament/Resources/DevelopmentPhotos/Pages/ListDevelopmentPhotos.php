<?php

namespace App\Filament\Resources\DevelopmentPhotos\Pages;

use App\Filament\Resources\DevelopmentPhotos\DevelopmentPhotoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDevelopmentPhotos extends ListRecords
{
    protected static string $resource = DevelopmentPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
