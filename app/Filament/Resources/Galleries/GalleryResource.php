<?php

namespace App\Filament\Resources\Galleries;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Galleries\Pages\ListGalleries;
use App\Models\Gallery;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GalleryResource extends BaseResource
{
    protected static ?string $model = Gallery::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|\UnitEnum|null $navigationGroup = 'Berita, Agenda & Multimedia';

    protected static ?string $navigationLabel = 'Galeri';

    protected static ?int $navigationSort = 4;

    protected static ?string $permission = 'manage_galleries';

    protected static ?string $modelLabel = 'Galeri';

    protected static ?string $pluralModelLabel = 'Galeri';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('gallery_category_id')
                ->label('Kategori Galeri')
                ->relationship('category', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            TextInput::make('media_type')
                ->label('Jenis Media')
                ->maxLength(255),
            FileUpload::make('file_path')
                ->label('Berkas')
                ->disk('public')
                ->directory('uploads/galleries')
                ->downloadable()
                ->openable(),
            TextInput::make('video_url')
                ->label('URL Video')
                ->url(),
            Textarea::make('caption')
                ->label('Keterangan Foto')
                ->rows(3),
            DateTimePicker::make('captured_at')
                ->label('Waktu Diambil'),
            TextInput::make('photographer')
                ->label('Fotografer')
                ->maxLength(255),
            Toggle::make('is_official_village_media')
                ->label('Media Resmi Desa'),
            Toggle::make('is_published')
                ->label('Dipublikasikan'),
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
                TextColumn::make('category.name')
                    ->label('Kategori Galeri')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                IconColumn::make('is_published')
                    ->label('Dipublikasikan')
                    ->boolean()
                    ->toggleable(),
                IconColumn::make('is_demo')
                    ->label('Data DEMO')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('captured_at')
                    ->label('Waktu Diambil')
                    ->dateTime('d M Y H:i')
                    ->sortable()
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
            'index' => ListGalleries::route('/'),
        ];
    }
}
