<?php

namespace App\Filament\Resources\BudgetFundingSources\Pages;

use App\Filament\Resources\BudgetFundingSources\BudgetFundingSourceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBudgetFundingSources extends ListRecords
{
    protected static string $resource = BudgetFundingSourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
