<?php

namespace App\Filament\Resources\MapCategories;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\MapCategories\Pages\ListMapCategories;
use App\Models\MapCategory;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MapCategoryResource extends BaseResource
{
    protected static ?string $model = MapCategory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Kategori Peta';

    protected static ?int $navigationSort = 12;

    protected static ?string $permission = 'manage_digital_maps';

    protected static ?string $modelLabel = 'Kategori Peta';

    protected static ?string $pluralModelLabel = 'Kategori Peta';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),
            TextInput::make('color_hex')
                ->label('Kode Warna (Hex)')
                ->maxLength(255),
            TextInput::make('icon_name')
                ->label('Nama Ikon')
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
            'index' => ListMapCategories::route('/'),
        ];
    }
}
