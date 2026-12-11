<?php

namespace App\Filament\Resources\Villages;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Villages\Pages\ListVillages;
use App\Models\Village;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VillageResource extends BaseResource
{
    protected static ?string $model = Village::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string|\UnitEnum|null $navigationGroup = 'Profil & Pemerintahan';

    protected static ?string $navigationLabel = 'Identitas Desa';

    protected static ?int $navigationSort = 1;

    protected static ?string $permission = 'manage_village_profile';

    protected static ?string $modelLabel = 'Identitas Desa';

    protected static ?string $pluralModelLabel = 'Identitas Desa';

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
            FileUpload::make('logo_path')
                ->label('Logo')
                ->disk('public')
                ->directory('uploads/villages')
                ->downloadable()
                ->openable()
                ->image(),
            TextInput::make('district')
                ->label('Kecamatan')
                ->maxLength(255),
            TextInput::make('regency')
                ->label('Kabupaten')
                ->maxLength(255),
            TextInput::make('province')
                ->label('Provinsi')
                ->maxLength(255),
            TextInput::make('country')
                ->label('Negara')
                ->maxLength(255),
            Textarea::make('office_address')
                ->label('Alamat Kantor')
                ->rows(3),
            TextInput::make('postal_code')
                ->label('Kode Pos')
                ->maxLength(255),
            TextInput::make('email')
                ->label('Email')
                ->maxLength(255),
            TextInput::make('phone')
                ->label('Telepon')
                ->maxLength(255),
            TextInput::make('whatsapp')
                ->label('WhatsApp')
                ->maxLength(255),
            TextInput::make('area_hectares')
                ->label('Luas (ha)')
                ->numeric(),
            TextInput::make('hamlet_count')
                ->label('Jumlah Dusun')
                ->numeric(),
            TextInput::make('latitude')
                ->label('Lintang')
                ->numeric()
                ->step('0.0000001'),
            TextInput::make('longitude')
                ->label('Bujur')
                ->numeric()
                ->step('0.0000001'),
            TextInput::make('tagline')
                ->label('Tagline')
                ->maxLength(255),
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
            'index' => ListVillages::route('/'),
        ];
    }
}
