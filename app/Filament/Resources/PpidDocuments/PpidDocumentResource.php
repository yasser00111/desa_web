<?php

namespace App\Filament\Resources\PpidDocuments;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\PpidDocuments\Pages\ListPpidDocuments;
use App\Models\PpidDocument;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PpidDocumentResource extends BaseResource
{
    protected static ?string $model = PpidDocument::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-arrow-down';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Dokumen PPID';

    protected static ?int $navigationSort = 13;

    protected static ?string $permission = 'manage_ppid_documents';

    protected static ?string $modelLabel = 'Dokumen PPID';

    protected static ?string $pluralModelLabel = 'Dokumen PPID';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('public_information_category_id')
                ->label('Kategori Informasi PPID')
                ->relationship('category', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            TextInput::make('document_number')
                ->label('Nomor Dokumen')
                ->maxLength(255),
            TextInput::make('year')
                ->label('Tahun')
                ->numeric(),
            DateTimePicker::make('published_at')
                ->label('Dipublikasikan Pada'),
            RichEditor::make('summary')
                ->label('Ringkasan')
                ->columnSpanFull(),
            TextInput::make('responsible_unit')
                ->label('Unit Penanggung Jawab')
                ->maxLength(255),
            FileUpload::make('file_path')
                ->label('Berkas')
                ->disk('public')
                ->directory('uploads/ppid_documents')
                ->downloadable()
                ->openable(),
            TextInput::make('download_count')
                ->label('Jumlah Unduhan')
                ->maxLength(255),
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
                    ->label('Kategori Informasi PPID')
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
                TextColumn::make('published_at')
                    ->label('Dipublikasikan Pada')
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
            'index' => ListPpidDocuments::route('/'),
        ];
    }
}
