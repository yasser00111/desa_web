<?php

namespace App\Filament\Resources\VillageBoundaries;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageBoundaries\Pages\ListVillageBoundaries;
use App\Models\VillageBoundary;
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

class VillageBoundaryResource extends BaseResource
{
    protected static ?string $model = VillageBoundary::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map';

    protected static string|\UnitEnum|null $navigationGroup = 'Profil & Pemerintahan';

    protected static ?string $navigationLabel = 'Batas Wilayah';

    protected static ?int $navigationSort = 8;

    protected static ?string $permission = 'manage_village_profile';

    protected static ?string $modelLabel = 'Batas Wilayah';

    protected static ?string $pluralModelLabel = 'Batas Wilayah';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_id')
                ->label('Desa')
                ->relationship('village', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('direction')
                ->label('Arah')
                ->maxLength(255),
            TextInput::make('adjacent_area')
                ->label('Wilayah Berbatasan')
                ->maxLength(255),
            Textarea::make('notes')
                ->label('Catatan')
                ->rows(3),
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
            'index' => ListVillageBoundaries::route('/'),
        ];
    }
}
