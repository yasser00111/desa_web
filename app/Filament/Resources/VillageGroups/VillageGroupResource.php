<?php

namespace App\Filament\Resources\VillageGroups;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageGroups\Pages\ListVillageGroups;
use App\Models\VillageGroup;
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

class VillageGroupResource extends BaseResource
{
    protected static ?string $model = VillageGroup::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static string|\UnitEnum|null $navigationGroup = 'Data Desa & SID';

    protected static ?string $navigationLabel = 'Dusun & Kelompok';

    protected static ?int $navigationSort = 5;

    protected static ?string $permission = 'manage_sid_data';

    protected static ?string $modelLabel = 'Dusun & Kelompok';

    protected static ?string $pluralModelLabel = 'Dusun & Kelompok';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('code')
                ->label('Kode')
                ->maxLength(255),
            TextInput::make('group_type')
                ->label('Jenis Kelompok')
                ->maxLength(255),
            TextInput::make('leader_name')
                ->label('Nama Ketua')
                ->maxLength(255),
            TextInput::make('household_count')
                ->label('Jumlah KK')
                ->maxLength(255),
            TextInput::make('population_count')
                ->label('Jumlah Penduduk')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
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
            'index' => ListVillageGroups::route('/'),
        ];
    }
}
