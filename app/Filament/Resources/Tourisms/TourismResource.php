<?php

namespace App\Filament\Resources\Tourisms;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Tourisms\Pages\ListTourisms;
use App\Models\Tourism;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TourismResource extends BaseResource
{
    protected static ?string $model = Tourism::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Wisata Desa';

    protected static ?int $navigationSort = 9;

    protected static ?string $permission = 'manage_tourism_culture';

    protected static ?string $modelLabel = 'Wisata Desa';

    protected static ?string $pluralModelLabel = 'Wisata Desa';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            TextInput::make('location')
                ->label('Lokasi')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            Textarea::make('facilities')
                ->label('Fasilitas (JSON)')
                ->rows(4)
                ->json(),
            TextInput::make('opening_hours')
                ->label('Jam Operasional')
                ->maxLength(255),
            TextInput::make('ticket_info')
                ->label('Info Tiket')
                ->maxLength(255),
            FileUpload::make('image_path')
                ->label('Gambar')
                ->disk('public')
                ->directory('uploads/tourism')
                ->downloadable()
                ->openable()
                ->image(),
            TextInput::make('video_url')
                ->label('URL Video')
                ->url(),
            TextInput::make('latitude')
                ->label('Lintang')
                ->numeric()
                ->step('0.0000001'),
            TextInput::make('longitude')
                ->label('Bujur')
                ->numeric()
                ->step('0.0000001'),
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
            'index' => ListTourisms::route('/'),
        ];
    }
}
