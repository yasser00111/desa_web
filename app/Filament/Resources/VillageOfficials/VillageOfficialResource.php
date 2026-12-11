<?php

namespace App\Filament\Resources\VillageOfficials;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageOfficials\Pages\ListVillageOfficials;
use App\Models\VillageOfficial;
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

class VillageOfficialResource extends BaseResource
{
    protected static ?string $model = VillageOfficial::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|\UnitEnum|null $navigationGroup = 'Profil & Pemerintahan';

    protected static ?string $navigationLabel = 'Aparatur Desa';

    protected static ?int $navigationSort = 6;

    protected static ?string $permission = 'manage_village_officials';

    protected static ?string $modelLabel = 'Aparatur Desa';

    protected static ?string $pluralModelLabel = 'Aparatur Desa';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_id')
                ->label('Desa')
                ->relationship('village', 'name')
                ->searchable()
                ->preload(),
            Select::make('parent_id')
                ->label('Induk')
                ->relationship('parent', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('position')
                ->label('Jabatan')
                ->maxLength(255),
            TextInput::make('department')
                ->label('Departemen')
                ->maxLength(255),
            TextInput::make('nip_nik_internal')
                ->label('NIP/NIK Internal')
                ->maxLength(255),
            Toggle::make('show_nip_public')
                ->label('Tampilkan NIP Publik'),
            FileUpload::make('photo_path')
                ->label('Foto')
                ->disk('public')
                ->directory('uploads/village_officials')
                ->downloadable()
                ->openable()
                ->image(),
            TextInput::make('term_period')
                ->label('Masa Jabatan')
                ->maxLength(255),
            RichEditor::make('duties_description')
                ->label('Uraian Tugas')
                ->columnSpanFull(),
            TextInput::make('display_order')
                ->label('Urutan Tampil')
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
                TextColumn::make('village.name')
                    ->label('Desa')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('parent.name')
                    ->label('Induk')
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
            'index' => ListVillageOfficials::route('/'),
        ];
    }
}
