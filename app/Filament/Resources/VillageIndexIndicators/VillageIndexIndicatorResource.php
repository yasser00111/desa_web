<?php

namespace App\Filament\Resources\VillageIndexIndicators;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageIndexIndicators\Pages\ListVillageIndexIndicators;
use App\Models\VillageIndexIndicator;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VillageIndexIndicatorResource extends BaseResource
{
    protected static ?string $model = VillageIndexIndicator::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static string|\UnitEnum|null $navigationGroup = 'Data Desa & SID';

    protected static ?string $navigationLabel = 'Indikator Indeks Desa';

    protected static ?int $navigationSort = 7;

    protected static ?string $permission = 'manage_village_indexes';

    protected static ?string $modelLabel = 'Indikator Indeks Desa';

    protected static ?string $pluralModelLabel = 'Indikator Indeks Desa';

    protected static ?string $recordTitleAttribute = 'indicator_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_index_id')
                ->label('Indeks Desa')
                ->relationship('villageIndex', 'id')
                ->searchable()
                ->preload(),
            TextInput::make('dimension')
                ->label('Dimensi')
                ->maxLength(255),
            TextInput::make('indicator_name')
                ->label('Nama Indikator')
                ->maxLength(255),
            TextInput::make('score')
                ->label('Skor')
                ->numeric(),
            TextInput::make('max_score')
                ->label('Skor Maksimal')
                ->numeric(),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('indicator_name')
                    ->label('Nama Indikator')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('villageIndex.id')
                    ->label('Indeks Desa')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('indicator_name')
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
            'index' => ListVillageIndexIndicators::route('/'),
        ];
    }
}
