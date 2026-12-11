<?php

namespace App\Filament\Resources\MapLocations;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\MapLocations\Pages\ListMapLocations;
use App\Models\MapLocation;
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

class MapLocationResource extends BaseResource
{
    protected static ?string $model = MapLocation::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Lokasi Peta Digital';

    protected static ?int $navigationSort = 13;

    protected static ?string $permission = 'manage_digital_maps';

    protected static ?string $modelLabel = 'Lokasi Peta Digital';

    protected static ?string $pluralModelLabel = 'Lokasi Peta Digital';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('map_category_id')
                ->label('Kategori Peta')
                ->relationship('category', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('address')
                ->label('Alamat')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            FileUpload::make('photo_path')
                ->label('Foto')
                ->disk('public')
                ->directory('uploads/map_locations')
                ->downloadable()
                ->openable()
                ->image(),
            TextInput::make('latitude')
                ->label('Lintang')
                ->numeric()
                ->step('0.0000001'),
            TextInput::make('longitude')
                ->label('Bujur')
                ->numeric()
                ->step('0.0000001'),
            TextInput::make('related_url')
                ->label('URL Terkait')
                ->url(),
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
                TextColumn::make('category.name')
                    ->label('Kategori Peta')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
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
            'index' => ListMapLocations::route('/'),
        ];
    }
}
