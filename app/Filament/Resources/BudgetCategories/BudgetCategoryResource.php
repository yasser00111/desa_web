<?php

namespace App\Filament\Resources\BudgetCategories;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\BudgetCategories\Pages\ListBudgetCategories;
use App\Models\BudgetCategory;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BudgetCategoryResource extends BaseResource
{
    protected static ?string $model = BudgetCategory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-group';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Kategori Anggaran';

    protected static ?int $navigationSort = 2;

    protected static ?string $permission = 'manage_budgets';

    protected static ?string $modelLabel = 'Kategori Anggaran';

    protected static ?string $pluralModelLabel = 'Kategori Anggaran';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('budget_id')
                ->label('APBDes')
                ->relationship('budget', 'title')
                ->searchable()
                ->preload(),
            TextInput::make('type')
                ->label('Tipe')
                ->maxLength(255),
            TextInput::make('code')
                ->label('Kode')
                ->maxLength(255),
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('sector')
                ->label('Sektor')
                ->maxLength(255),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('budget.title')
                    ->label('APBDes')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBudgetCategories::route('/'),
        ];
    }
}
