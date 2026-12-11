<?php

namespace App\Filament\Resources\Agendas;

use App\Filament\Resources\Agendas\Pages\ListAgendas;
use App\Filament\Resources\BaseResource;
use App\Models\Agenda;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AgendaResource extends BaseResource
{
    protected static ?string $model = Agenda::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string|\UnitEnum|null $navigationGroup = 'Berita, Agenda & Multimedia';

    protected static ?string $navigationLabel = 'Agenda Desa';

    protected static ?int $navigationSort = 3;

    protected static ?string $permission = 'manage_agendas';

    protected static ?string $modelLabel = 'Agenda Desa';

    protected static ?string $pluralModelLabel = 'Agenda Desa';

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
            DatePicker::make('event_date')
                ->label('Tanggal Acara'),
            TextInput::make('start_time')
                ->label('Waktu Mulai')
                ->maxLength(255),
            TextInput::make('end_time')
                ->label('Waktu Selesai')
                ->maxLength(255),
            TextInput::make('location')
                ->label('Lokasi')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            TextInput::make('organizer')
                ->label('Penyelenggara')
                ->maxLength(255),
            FileUpload::make('documentation_path')
                ->label('Berkas Dokumentasi')
                ->disk('public')
                ->directory('uploads/agendas')
                ->downloadable()
                ->openable(),
            Select::make('status')
                ->label('Status')
                ->options([
                    'terjadwal' => 'Terjadwal',
                    'berlangsung' => 'Berlangsung',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ])
                ->required(),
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
            'index' => ListAgendas::route('/'),
        ];
    }
}
