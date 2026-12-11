<?php

namespace App\Filament\Resources\Umkms;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Umkms\Pages\ListUmkms;
use App\Models\Umkm;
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

class UmkmResource extends BaseResource
{
    protected static ?string $model = Umkm::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'UMKM';

    protected static ?int $navigationSort = 5;

    protected static ?string $permission = 'manage_umkm_bumdes';

    protected static ?string $modelLabel = 'UMKM';

    protected static ?string $pluralModelLabel = 'UMKM';

    protected static ?string $recordTitleAttribute = 'business_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('business_name')
                ->label('Nama Usaha')
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),
            TextInput::make('owner_name')
                ->label('Nama Pemilik')
                ->maxLength(255),
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            FileUpload::make('logo_path')
                ->label('Logo')
                ->disk('public')
                ->directory('uploads/umkms')
                ->downloadable()
                ->openable()
                ->image(),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            TextInput::make('location')
                ->label('Lokasi')
                ->maxLength(255),
            TextInput::make('business_contact')
                ->label('Kontak Usaha')
                ->maxLength(255),
            TextInput::make('whatsapp_number')
                ->label('Nomor WhatsApp')
                ->maxLength(255),
            Toggle::make('contact_approved')
                ->label('Kontak Disetujui'),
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
                TextColumn::make('business_name')
                    ->label('Nama Usaha')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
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
            ->defaultSort('business_name')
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
            'index' => ListUmkms::route('/'),
        ];
    }
}
