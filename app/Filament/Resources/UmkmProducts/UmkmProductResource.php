<?php

namespace App\Filament\Resources\UmkmProducts;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\UmkmProducts\Pages\ListUmkmProducts;
use App\Models\UmkmProduct;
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

class UmkmProductResource extends BaseResource
{
    protected static ?string $model = UmkmProduct::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Produk UMKM';

    protected static ?int $navigationSort = 6;

    protected static ?string $permission = 'manage_umkm_bumdes';

    protected static ?string $modelLabel = 'Produk UMKM';

    protected static ?string $pluralModelLabel = 'Produk UMKM';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('umkm_id')
                ->label('UMKM')
                ->relationship('umkm', 'business_name')
                ->searchable()
                ->preload(),
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),
            TextInput::make('commodity_category')
                ->label('Kategori Komoditas')
                ->maxLength(255),
            TextInput::make('price')
                ->label('Harga')
                ->numeric()
                ->prefix('Rp'),
            TextInput::make('price_unit')
                ->label('Satuan Harga')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            FileUpload::make('image_path')
                ->label('Gambar')
                ->disk('public')
                ->directory('uploads/umkm_products')
                ->downloadable()
                ->openable()
                ->image(),
            Toggle::make('is_available')
                ->label('Tersedia'),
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
                TextColumn::make('umkm.business_name')
                    ->label('UMKM')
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
            'index' => ListUmkmProducts::route('/'),
        ];
    }
}
