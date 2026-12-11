<?php

namespace App\Filament\Resources\BackupLogs;

use App\Filament\Resources\BackupLogs\Pages\ListBackupLogs;
use App\Filament\Resources\BaseResource;
use App\Models\BackupLog;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BackupLogResource extends BaseResource
{
    protected static ?string $model = BackupLog::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-circle-stack';

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem & Evaluasi Lomba';

    protected static ?string $navigationLabel = 'Backup Database';

    protected static ?int $navigationSort = 5;

    protected static ?string $permission = 'manage_backups';

    protected static ?string $modelLabel = 'Backup Database';

    protected static ?string $pluralModelLabel = 'Backup Database';

    protected static ?string $recordTitleAttribute = 'file_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('created_by')
                ->label('Dibuat Oleh')
                ->relationship('creator', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
            TextInput::make('file_name')
                ->label('Nama Berkas')
                ->maxLength(255),
            TextInput::make('disk')
                ->label('Disk Penyimpanan')
                ->maxLength(255),
            FileUpload::make('file_path')
                ->label('Berkas')
                ->disk('public')
                ->directory('uploads/backup_logs')
                ->downloadable()
                ->openable(),
            TextInput::make('file_size_bytes')
                ->label('Ukuran Berkas (byte)')
                ->numeric(),
            TextInput::make('status')
                ->label('Status')
                ->maxLength(50),
            TextInput::make('type')
                ->label('Tipe')
                ->maxLength(255),
            Textarea::make('notes')
                ->label('Catatan')
                ->rows(3),
            DateTimePicker::make('backed_up_at')
                ->label('Waktu Backup'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('file_name')
                    ->label('Nama Berkas')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('backed_up_at')
                    ->label('Waktu Backup')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('file_name');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBackupLogs::route('/'),
        ];
    }
}
