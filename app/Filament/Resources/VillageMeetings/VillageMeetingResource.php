<?php

namespace App\Filament\Resources\VillageMeetings;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageMeetings\Pages\ListVillageMeetings;
use App\Models\VillageMeeting;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VillageMeetingResource extends BaseResource
{
    protected static ?string $model = VillageMeeting::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'Musyawarah Desa';

    protected static ?int $navigationSort = 5;

    protected static ?string $permission = 'manage_surveys_meetings';

    protected static ?string $modelLabel = 'Musyawarah Desa';

    protected static ?string $pluralModelLabel = 'Musyawarah Desa';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),
            DatePicker::make('meeting_date')
                ->label('Tanggal Musyawarah'),
            TextInput::make('start_time')
                ->label('Waktu Mulai')
                ->maxLength(255),
            TextInput::make('location')
                ->label('Lokasi')
                ->maxLength(255),
            RichEditor::make('agenda_summary')
                ->label('Ringkasan Agenda')
                ->columnSpanFull(),
            RichEditor::make('result_summary')
                ->label('Ringkasan Hasil')
                ->columnSpanFull(),
            TextInput::make('status')
                ->label('Status')
                ->maxLength(50),
            Toggle::make('registration_open')
                ->label('Pendaftaran Dibuka'),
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
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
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
            'index' => ListVillageMeetings::route('/'),
        ];
    }
}
