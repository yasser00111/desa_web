<?php

namespace App\Filament\Resources\BumdesUnits;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\BumdesUnits\Pages\ListBumdesUnits;
use App\Models\BumdesUnit;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BumdesUnitResource extends BaseResource
{
    protected static ?string $model = BumdesUnit::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Unit Usaha BUMDesa';

    protected static ?int $navigationSort = 8;

    protected static ?string $permission = 'manage_umkm_bumdes';

    protected static ?string $modelLabel = 'Unit Usaha BUMDesa';

    protected static ?string $pluralModelLabel = 'Unit Usaha BUMDesa';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('bumdes_id')
                ->label('BUMDesa')
                ->relationship('bumdes', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('unit_name')
                ->label('Nama Unit')
                ->maxLength(255),
            TextInput::make('sector')
                ->label('Sektor')
                ->maxLength(255),
            TextInput::make('manager_name')
                ->label('Nama Pengelola')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            TextInput::make('status')
                ->label('Status')
                ->maxLength(50),
            Toggle::make('is_demo')
                ->label('Data DEMO'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('bumdes.name')
                    ->label('BUMDesa')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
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
            'index' => ListBumdesUnits::route('/'),
        ];
    }
}
