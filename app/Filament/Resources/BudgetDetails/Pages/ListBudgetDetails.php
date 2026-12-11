<?php

namespace App\Filament\Resources\BudgetDetails\Pages;

use App\Filament\Resources\BudgetDetails\BudgetDetailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBudgetDetails extends ListRecords
{
    protected static string $resource = BudgetDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
