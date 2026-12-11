<?php

namespace App\Filament\Resources\MapBoundaries;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\MapBoundaries\Pages\ListMapBoundaries;
use App\Models\MapBoundary;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MapBoundaryResource extends BaseResource
{
    protected static ?string $model = MapBoundary::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-globe-alt';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Batas Wilayah Peta';

    protected static ?int $navigationSort = 14;

    protected static ?string $permission = 'manage_digital_maps';

    protected static ?string $modelLabel = 'Batas Wilayah Peta';

    protected static ?string $pluralModelLabel = 'Batas Wilayah Peta';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            Select::make('boundary_type')
                ->label('Jenis Batas')
                ->options([
                    'desa' => 'Desa',
                    'dusun' => 'Dusun',
                    'zona' => 'Zona',
                ]),
            Textarea::make('geojson_coordinates')
                ->label('Koordinat GeoJSON (JSON)')
                ->rows(4)
                ->json(),
            TextInput::make('stroke_color')
                ->label('Warna Garis')
                ->maxLength(255),
            TextInput::make('fill_color')
                ->label('Warna Isi')
                ->maxLength(255),
            TextInput::make('fill_opacity')
                ->label('Opasitas Isi')
                ->numeric(),
            Toggle::make('is_active')
                ->label('Aktif'),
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
                TextColumn::make('verification_status')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->searchable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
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
            'index' => ListMapBoundaries::route('/'),
        ];
    }
}
