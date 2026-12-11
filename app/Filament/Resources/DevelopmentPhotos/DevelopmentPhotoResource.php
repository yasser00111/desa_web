<?php

namespace App\Filament\Resources\DevelopmentPhotos;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\DevelopmentPhotos\Pages\ListDevelopmentPhotos;
use App\Models\DevelopmentPhoto;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DevelopmentPhotoResource extends BaseResource
{
    protected static ?string $model = DevelopmentPhoto::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Foto Pembangunan';

    protected static ?int $navigationSort = 11;

    protected static ?string $permission = 'manage_development_projects';

    protected static ?string $modelLabel = 'Foto Pembangunan';

    protected static ?string $pluralModelLabel = 'Foto Pembangunan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('development_project_id')
                ->label('Proyek Pembangunan')
                ->relationship('project', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('stage')
                ->label('Tahap')
                ->maxLength(255),
            FileUpload::make('image_path')
                ->label('Gambar')
                ->disk('public')
                ->directory('uploads/development_photos')
                ->downloadable()
                ->openable()
                ->image(),
            TextInput::make('caption')
                ->label('Keterangan Foto')
                ->maxLength(255),
            DateTimePicker::make('taken_at')
                ->label('Waktu Pengambilan'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('project.name')
                    ->label('Proyek Pembangunan')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('taken_at')
                    ->label('Waktu Pengambilan')
                    ->dateTime('d M Y H:i')
                    ->sortable()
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
            'index' => ListDevelopmentPhotos::route('/'),
        ];
    }
}
