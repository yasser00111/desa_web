<?php

namespace App\Filament\Resources\BudgetRealizations;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\BudgetRealizations\Pages\ListBudgetRealizations;
use App\Models\BudgetRealization;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BudgetRealizationResource extends BaseResource
{
    protected static ?string $model = BudgetRealization::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-trending-up';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Realisasi Anggaran';

    protected static ?int $navigationSort = 4;

    protected static ?string $permission = 'manage_realizations';

    protected static ?string $modelLabel = 'Realisasi Anggaran';

    protected static ?string $pluralModelLabel = 'Realisasi Anggaran';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('budget_detail_id')
                ->label('Rincian Anggaran')
                ->relationship('detail', 'id')
                ->searchable()
                ->preload(),
            DatePicker::make('realization_date')
                ->label('Tanggal Realisasi'),
            TextInput::make('quarter')
                ->label('Triwulan')
                ->numeric(),
            TextInput::make('amount')
                ->label('Jumlah')
                ->numeric()
                ->prefix('Rp'),
            TextInput::make('reference_number')
                ->label('Nomor Referensi')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            Select::make('recorded_by')
                ->label('Dicatat Oleh')
                ->relationship('recorder', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
            Toggle::make('is_demo')
                ->label('Data DEMO'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('detail.id')
                    ->label('Rincian Anggaran')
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
            'index' => ListBudgetRealizations::route('/'),
        ];
    }
}
