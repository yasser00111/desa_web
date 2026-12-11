<?php

namespace App\Filament\Resources\AgricultureCommodities;

use App\Filament\Resources\AgricultureCommodities\Pages\ListAgricultureCommodities;
use App\Filament\Resources\BaseResource;
use App\Models\AgricultureCommodity;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AgricultureCommodityResource extends BaseResource
{
    protected static ?string $model = AgricultureCommodity::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-beaker';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Komoditas Pertanian';

    protected static ?int $navigationSort = 4;

    protected static ?string $permission = 'manage_agriculture';

    protected static ?string $modelLabel = 'Komoditas Pertanian';

    protected static ?string $pluralModelLabel = 'Komoditas Pertanian';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('agriculture_group_id')
                ->label('Kelompok Tani')
                ->relationship('group', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),
            TextInput::make('sector')
                ->label('Sektor')
                ->maxLength(255),
            TextInput::make('planting_season')
                ->label('Musim Tanam')
                ->maxLength(255),
            TextInput::make('harvest_period')
                ->label('Masa Panen')
                ->maxLength(255),
            TextInput::make('production_volume_note')
                ->label('Catatan Volume Produksi')
                ->maxLength(255),
            TextInput::make('land_area_ha')
                ->label('Luas Lahan (ha)')
                ->numeric(),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            FileUpload::make('image_path')
                ->label('Gambar')
                ->disk('public')
                ->directory('uploads/agriculture_commodities')
                ->downloadable()
                ->openable()
                ->image(),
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
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('group.name')
                    ->label('Kelompok Tani')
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
            'index' => ListAgricultureCommodities::route('/'),
        ];
    }
}
