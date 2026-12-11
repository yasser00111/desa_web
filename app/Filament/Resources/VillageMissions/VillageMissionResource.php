<?php

namespace App\Filament\Resources\VillageMissions;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageMissions\Pages\ListVillageMissions;
use App\Models\VillageMission;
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

class VillageMissionResource extends BaseResource
{
    protected static ?string $model = VillageMission::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-list-bullet';

    protected static string|\UnitEnum|null $navigationGroup = 'Profil & Pemerintahan';

    protected static ?string $navigationLabel = 'Misi Desa';

    protected static ?int $navigationSort = 5;

    protected static ?string $permission = 'manage_village_profile';

    protected static ?string $modelLabel = 'Misi Desa';

    protected static ?string $pluralModelLabel = 'Misi Desa';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_id')
                ->label('Desa')
                ->relationship('village', 'name')
                ->searchable()
                ->preload(),
            Select::make('village_vision_id')
                ->label('Visi Desa')
                ->relationship('vision', 'id')
                ->searchable()
                ->preload(),
            TextInput::make('sequence_number')
                ->label('Nomor Urut')
                ->numeric(),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            Toggle::make('is_active')
                ->label('Aktif'),
            Toggle::make('is_demo')
                ->label('Data DEMO'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('village.name')
                    ->label('Desa')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('vision.id')
                    ->label('Visi Desa')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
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
            ->defaultSort('title')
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
            'index' => ListVillageMissions::route('/'),
        ];
    }
}
