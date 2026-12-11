<?php

namespace App\Filament\Resources\VillageProfiles;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageProfiles\Pages\ListVillageProfiles;
use App\Models\VillageProfile;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VillageProfileResource extends BaseResource
{
    protected static ?string $model = VillageProfile::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home-modern';

    protected static string|\UnitEnum|null $navigationGroup = 'Profil & Pemerintahan';

    protected static ?string $navigationLabel = 'Profil & Sambutan';

    protected static ?int $navigationSort = 2;

    protected static ?string $permission = 'manage_village_profile';

    protected static ?string $modelLabel = 'Profil & Sambutan';

    protected static ?string $pluralModelLabel = 'Profil & Sambutan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_id')
                ->label('Desa')
                ->relationship('village', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('hero_title')
                ->label('Judul Hero')
                ->maxLength(255),
            TextInput::make('hero_subtitle')
                ->label('Subjudul Hero')
                ->maxLength(255),
            Textarea::make('hero_description')
                ->label('Deskripsi Hero')
                ->rows(3),
            FileUpload::make('hero_image_path')
                ->label('Gambar Hero')
                ->disk('public')
                ->directory('uploads/village_profiles')
                ->downloadable()
                ->openable()
                ->image(),
            TextInput::make('head_name')
                ->label('Nama Kepala Desa')
                ->maxLength(255),
            TextInput::make('head_title')
                ->label('Jabatan Kepala Desa')
                ->maxLength(255),
            FileUpload::make('head_photo_path')
                ->label('Foto Kepala Desa')
                ->disk('public')
                ->directory('uploads/village_profiles')
                ->downloadable()
                ->openable()
                ->image(),
            RichEditor::make('head_greeting')
                ->label('Sambutan Kepala Desa')
                ->columnSpanFull(),
            RichEditor::make('about_summary')
                ->label('Ringkasan Profil')
                ->columnSpanFull(),
            RichEditor::make('geographic_condition')
                ->label('Kondisi Geografis')
                ->columnSpanFull(),
            RichEditor::make('demographic_summary')
                ->label('Ringkasan Demografi')
                ->columnSpanFull(),
            TextInput::make('elevation_mdpl')
                ->label('Ketinggian (mdpl)')
                ->maxLength(255),
            RichEditor::make('climate_info')
                ->label('Kondisi Iklim')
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
            'index' => ListVillageProfiles::route('/'),
        ];
    }
}
