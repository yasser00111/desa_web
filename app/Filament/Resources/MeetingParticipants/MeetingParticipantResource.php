<?php

namespace App\Filament\Resources\MeetingParticipants;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\MeetingParticipants\Pages\ListMeetingParticipants;
use App\Models\MeetingParticipant;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MeetingParticipantResource extends BaseResource
{
    protected static ?string $model = MeetingParticipant::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'Peserta Musyawarah';

    protected static ?int $navigationSort = 6;

    protected static ?string $permission = 'manage_surveys_meetings';

    protected static ?string $modelLabel = 'Peserta Musyawarah';

    protected static ?string $pluralModelLabel = 'Peserta Musyawarah';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_meeting_id')
                ->label('Musyawarah Desa')
                ->relationship('meeting', 'title')
                ->searchable()
                ->preload(),
            TextInput::make('participant_name')
                ->label('Nama Peserta')
                ->maxLength(255),
            TextInput::make('hamlet')
                ->label('Dusun')
                ->maxLength(255),
            TextInput::make('institution_or_role')
                ->label('Lembaga / Jabatan')
                ->maxLength(255),
            Textarea::make('contact_encrypted')
                ->label('Kontak (terenkripsi)')
                ->rows(3),
            TextInput::make('attendance_status')
                ->label('Status Kehadiran')
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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
            'index' => ListMeetingParticipants::route('/'),
        ];
    }
}
