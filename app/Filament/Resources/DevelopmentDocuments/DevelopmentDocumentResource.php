<?php

namespace App\Filament\Resources\DevelopmentDocuments;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\DevelopmentDocuments\Pages\ListDevelopmentDocuments;
use App\Models\DevelopmentDocument;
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

class DevelopmentDocumentResource extends BaseResource
{
    protected static ?string $model = DevelopmentDocument::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Dokumen Pembangunan';

    protected static ?int $navigationSort = 10;

    protected static ?string $permission = 'manage_development_projects';

    protected static ?string $modelLabel = 'Dokumen Pembangunan';

    protected static ?string $pluralModelLabel = 'Dokumen Pembangunan';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('development_project_id')
                ->label('Proyek Pembangunan')
                ->relationship('project', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            FileUpload::make('file_path')
                ->label('Berkas')
                ->disk('public')
                ->directory('uploads/development_documents')
                ->downloadable()
                ->openable(),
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
                TextColumn::make('project.name')
                    ->label('Proyek Pembangunan')
                    ->searchable()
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
            'index' => ListDevelopmentDocuments::route('/'),
        ];
    }
}
