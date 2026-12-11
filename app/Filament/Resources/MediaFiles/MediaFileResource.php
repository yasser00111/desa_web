<?php

namespace App\Filament\Resources\MediaFiles;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\MediaFiles\Pages\ListMediaFiles;
use App\Models\MediaFile;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MediaFileResource extends BaseResource
{
    protected static ?string $model = MediaFile::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-folder';

    protected static string|\UnitEnum|null $navigationGroup = 'Berita, Agenda & Multimedia';

    protected static ?string $navigationLabel = 'Berkas Media';

    protected static ?int $navigationSort = 6;

    protected static ?string $permission = 'manage_galleries';

    protected static ?string $modelLabel = 'Berkas Media';

    protected static ?string $pluralModelLabel = 'Berkas Media';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            TextInput::make('disk')
                ->label('Disk Penyimpanan')
                ->maxLength(255),
            FileUpload::make('file_path')
                ->label('Berkas')
                ->disk('public')
                ->directory('uploads/media_files')
                ->downloadable()
                ->openable(),
            TextInput::make('mime_type')
                ->label('Tipe MIME')
                ->maxLength(255),
            TextInput::make('size_bytes')
                ->label('Ukuran (byte)')
                ->numeric(),
            Select::make('uploaded_by')
                ->label('Diunggah Oleh')
                ->relationship('uploader', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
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
            'index' => ListMediaFiles::route('/'),
        ];
    }
}
