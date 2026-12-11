<?php

namespace App\Filament\Resources\PpidRequests;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\PpidRequests\Pages\ListPpidRequests;
use App\Models\PpidRequest;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PpidRequestResource extends BaseResource
{
    protected static ?string $model = PpidRequest::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-envelope-open';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'Permohonan Informasi PPID';

    protected static ?int $navigationSort = 10;

    protected static ?string $permission = 'process_ppid_requests';

    protected static ?string $modelLabel = 'Permohonan Informasi PPID';

    protected static ?string $pluralModelLabel = 'Permohonan Informasi PPID';

    protected static ?string $recordTitleAttribute = 'request_number';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('request_number')
                ->label('Nomor Permohonan')
                ->maxLength(255),
            TextInput::make('request_type')
                ->label('Jenis Permohonan')
                ->maxLength(255),
            TextInput::make('applicant_name')
                ->label('Nama Pemohon')
                ->maxLength(255),
            Textarea::make('applicant_contact_encrypted')
                ->label('Kontak Pemohon (terenkripsi)')
                ->rows(3),
            TextInput::make('applicant_email')
                ->label('Email Pemohon')
                ->maxLength(255),
            RichEditor::make('information_requested')
                ->label('Informasi yang Diminta')
                ->columnSpanFull(),
            RichEditor::make('purpose')
                ->label('Tujuan')
                ->columnSpanFull(),
            TextInput::make('delivery_method')
                ->label('Metode Penyampaian')
                ->maxLength(255),
            Select::make('status')
                ->label('Status')
                ->options([
                    'menunggu' => 'Menunggu',
                    'diproses' => 'Diproses',
                    'selesai' => 'Selesai',
                    'ditolak' => 'Ditolak',
                ])
                ->required(),
            RichEditor::make('decision_notes')
                ->label('Catatan Keputusan')
                ->columnSpanFull(),
            FileUpload::make('response_file_path')
                ->label('Berkas Tanggapan')
                ->disk('private')
                ->directory('uploads/ppid_requests')
                ->downloadable()
                ->openable(),
            Select::make('handled_by')
                ->label('Ditangani Oleh')
                ->relationship('handler', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('request_number')
                    ->label('Nomor Permohonan')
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
            ->defaultSort('request_number')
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
            'index' => ListPpidRequests::route('/'),
        ];
    }
}
