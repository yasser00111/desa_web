<?php

namespace App\Filament\Resources\Complaints;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Complaints\Pages\ListComplaints;
use App\Models\Complaint;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ComplaintResource extends BaseResource
{
    protected static ?string $model = Complaint::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'Pengaduan Masyarakat';

    protected static ?int $navigationSort = 8;

    protected static ?string $permission = 'manage_complaints';

    protected static ?string $modelLabel = 'Pengaduan Masyarakat';

    protected static ?string $pluralModelLabel = 'Pengaduan Masyarakat';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('ticket_number')
                ->label('Nomor Tiket')
                ->maxLength(255),
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            TextInput::make('location')
                ->label('Lokasi')
                ->maxLength(255),
            FileUpload::make('evidence_file_path')
                ->label('Berkas Bukti')
                ->disk('private')
                ->directory('uploads/complaints')
                ->downloadable()
                ->openable(),
            TextInput::make('evidence_disk')
                ->label('Disk Bukti')
                ->maxLength(255),
            TextInput::make('reporter_name')
                ->label('Nama Pelapor')
                ->maxLength(255),
            Textarea::make('reporter_contact_encrypted')
                ->label('Kontak Pelapor (terenkripsi)')
                ->rows(3),
            Toggle::make('is_anonymous')
                ->label('Anonim'),
            Select::make('status')
                ->label('Status')
                ->options([
                    'diterima' => 'Diterima',
                    'diverifikasi' => 'Diverifikasi',
                    'ditindaklanjuti' => 'Ditindaklanjuti',
                    'selesai' => 'Selesai',
                    'ditolak' => 'Ditolak',
                ])
                ->required(),
            Select::make('assigned_to')
                ->label('Ditugaskan Kepada')
                ->relationship('assignee', 'name')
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
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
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
            'index' => ListComplaints::route('/'),
        ];
    }
}
