<?php

namespace App\Filament\Resources\VillageStatistics;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageStatistics\Pages\ListVillageStatistics;
use App\Models\VillageStatistic;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VillageStatisticResource extends BaseResource
{
    protected static ?string $model = VillageStatistic::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|\UnitEnum|null $navigationGroup = 'Data Desa & SID';

    protected static ?string $navigationLabel = 'Statistik Desa';

    protected static ?int $navigationSort = 1;

    protected static ?string $permission = 'manage_statistics';

    protected static ?string $modelLabel = 'Statistik Desa';

    protected static ?string $pluralModelLabel = 'Statistik Desa';

    protected static ?string $recordTitleAttribute = 'label';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_id')
                ->label('Desa')
                ->relationship('village', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('year')
                ->label('Tahun')
                ->numeric(),
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            TextInput::make('label')
                ->label('Label')
                ->maxLength(255),
            TextInput::make('value')
                ->label('Nilai')
                ->numeric(),
            TextInput::make('unit')
                ->label('Unit')
                ->maxLength(255),
            TextInput::make('source')
                ->label('Sumber')
                ->maxLength(255),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric(),
            Select::make('verification_status')
                ->label('Status Verifikasi')
                ->options([
                    'demo' => 'DEMO',
                    'draft' => 'Draft',
                    'verified' => 'Terverifikasi',
                ])
                ->default('demo'),
            Toggle::make('is_demo')
                ->label('Data DEMO'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->label('Label')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('village.name')
                    ->label('Desa')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('verification_status')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->searchable(),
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
            ->defaultSort('label')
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
            'index' => ListVillageStatistics::route('/'),
        ];
    }
}
