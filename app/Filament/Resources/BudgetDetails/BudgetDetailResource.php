<?php

namespace App\Filament\Resources\BudgetDetails;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\BudgetDetails\Pages\ListBudgetDetails;
use App\Models\BudgetDetail;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BudgetDetailResource extends BaseResource
{
    protected static ?string $model = BudgetDetail::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-list-bullet';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Rincian Anggaran';

    protected static ?int $navigationSort = 3;

    protected static ?string $permission = 'manage_budgets';

    protected static ?string $modelLabel = 'Rincian Anggaran';

    protected static ?string $pluralModelLabel = 'Rincian Anggaran';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('budget_category_id')
                ->label('Kategori Anggaran')
                ->relationship('category', 'name')
                ->searchable()
                ->preload(),
            Select::make('budget_funding_source_id')
                ->label('Sumber Dana')
                ->relationship('fundingSource', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('program_code')
                ->label('Kode Program')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            TextInput::make('budget_amount')
                ->label('Jumlah Anggaran')
                ->numeric()
                ->prefix('Rp'),
            Textarea::make('notes')
                ->label('Catatan')
                ->rows(3),
            Toggle::make('is_demo')
                ->label('Data DEMO'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category.name')
                    ->label('Kategori Anggaran')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('fundingSource.name')
                    ->label('Sumber Dana')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                IconColumn::make('is_demo')
                    ->label('Data DEMO')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc')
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
            'index' => ListBudgetDetails::route('/'),
        ];
    }
}
