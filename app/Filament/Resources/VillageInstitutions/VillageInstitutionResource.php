<?php

namespace App\Filament\Resources\VillageInstitutions;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageInstitutions\Pages\ListVillageInstitutions;
use App\Models\VillageInstitution;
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

class VillageInstitutionResource extends BaseResource
{
    protected static ?string $model = VillageInstitution::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-library';

    protected static string|\UnitEnum|null $navigationGroup = 'Profil & Pemerintahan';

    protected static ?string $navigationLabel = 'Lembaga Desa';

    protected static ?int $navigationSort = 7;

    protected static ?string $permission = 'manage_village_institutions';

    protected static ?string $modelLabel = 'Lembaga Desa';

    protected static ?string $pluralModelLabel = 'Lembaga Desa';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_id')
                ->label('Desa')
                ->relationship('village', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('short_name')
                ->label('Nama Singkat')
                ->maxLength(255),
            TextInput::make('type')
                ->label('Tipe')
                ->maxLength(255),
            TextInput::make('leader_name')
                ->label('Nama Ketua')
                ->maxLength(255),
            TextInput::make('member_count')
                ->label('Jumlah Anggota')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            RichEditor::make('tasks')
                ->label('Tugas')
                ->columnSpanFull(),
            TextInput::make('decree_number')
                ->label('Nomor SK')
                ->maxLength(255),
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
                TextColumn::make('village.name')
                    ->label('Desa')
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
            'index' => ListVillageInstitutions::route('/'),
        ];
    }
}
