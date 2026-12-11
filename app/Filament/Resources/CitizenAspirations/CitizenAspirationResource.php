<?php

namespace App\Filament\Resources\CitizenAspirations;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\CitizenAspirations\Pages\ListCitizenAspirations;
use App\Models\CitizenAspiration;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CitizenAspirationResource extends BaseResource
{
    protected static ?string $model = CitizenAspiration::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'Aspirasi Warga';

    protected static ?int $navigationSort = 1;

    protected static ?string $permission = 'moderate_aspirations';

    protected static ?string $modelLabel = 'Aspirasi Warga';

    protected static ?string $pluralModelLabel = 'Aspirasi Warga';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('sender_name')
                ->label('Nama Pengirim')
                ->maxLength(255),
            TextInput::make('hamlet')
                ->label('Dusun')
                ->maxLength(255),
            Textarea::make('contact_encrypted')
                ->label('Kontak (terenkripsi)')
                ->rows(3),
            TextInput::make('type')
                ->label('Tipe')
                ->maxLength(255),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            RichEditor::make('content')
                ->label('Konten')
                ->columnSpanFull(),
            TextInput::make('proposed_location')
                ->label('Usulan Lokasi')
                ->maxLength(255),
            Select::make('moderation_status')
                ->label('Status Moderasi')
                ->options([
                    'pending' => 'Menunggu Moderasi',
                    'approved' => 'Dipublikasikan',
                    'rejected' => 'Ditolak',
                ]),
            RichEditor::make('admin_response')
                ->label('Tanggapan Admin')
                ->columnSpanFull(),
            Select::make('moderated_by')
                ->label('Dimoderasi Oleh')
                ->relationship('moderator', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
            DateTimePicker::make('moderated_at')
                ->label('Dimoderasi Pada'),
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
                TextColumn::make('moderation_status')
                    ->label('Status Moderasi')
                    ->badge()
                    ->searchable(),
                IconColumn::make('is_demo')
                    ->label('Data DEMO')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('moderated_at')
                    ->label('Dimoderasi Pada')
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
            'index' => ListCitizenAspirations::route('/'),
        ];
    }
}
