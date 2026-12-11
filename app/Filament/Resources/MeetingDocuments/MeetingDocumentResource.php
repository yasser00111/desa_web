<?php

namespace App\Filament\Resources\MeetingDocuments;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\MeetingDocuments\Pages\ListMeetingDocuments;
use App\Models\MeetingDocument;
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

class MeetingDocumentResource extends BaseResource
{
    protected static ?string $model = MeetingDocument::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'Dokumen Musyawarah';

    protected static ?int $navigationSort = 7;

    protected static ?string $permission = 'manage_surveys_meetings';

    protected static ?string $modelLabel = 'Dokumen Musyawarah';

    protected static ?string $pluralModelLabel = 'Dokumen Musyawarah';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_meeting_id')
                ->label('Musyawarah Desa')
                ->relationship('meeting', 'title')
                ->searchable()
                ->preload(),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            FileUpload::make('file_path')
                ->label('Berkas')
                ->disk('public')
                ->directory('uploads/meeting_documents')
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
                TextColumn::make('meeting.title')
                    ->label('Musyawarah Desa')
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
            'index' => ListMeetingDocuments::route('/'),
        ];
    }
}
