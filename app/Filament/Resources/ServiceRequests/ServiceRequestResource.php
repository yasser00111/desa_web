<?php

namespace App\Filament\Resources\ServiceRequests;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ServiceRequests\Pages\ListServiceRequests;
use App\Models\ServiceRequest;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServiceRequestResource extends BaseResource
{
    protected static ?string $model = ServiceRequest::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'Permohonan Surat';

    protected static ?int $navigationSort = 5;

    protected static ?string $permission = 'process_service_requests';

    protected static ?string $modelLabel = 'Permohonan Surat';

    protected static ?string $pluralModelLabel = 'Permohonan Surat';

    protected static ?string $recordTitleAttribute = 'registration_number';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('service_id')
                ->label('Layanan')
                ->relationship('service', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('registration_number')
                ->label('Nomor Registrasi')
                ->maxLength(255),
            TextInput::make('applicant_name')
                ->label('Nama Pemohon')
                ->maxLength(255),
            Textarea::make('applicant_nik_encrypted')
                ->label('NIK Pemohon (terenkripsi)')
                ->rows(3),
            Textarea::make('applicant_phone_encrypted')
                ->label('Telepon Pemohon (terenkripsi)')
                ->rows(3),
            TextInput::make('applicant_email')
                ->label('Email Pemohon')
                ->maxLength(255),
            Textarea::make('applicant_address')
                ->label('Alamat Pemohon')
                ->rows(3),
            Textarea::make('form_payload')
                ->label('Data Formulir (JSON)')
                ->rows(4)
                ->json(),
            RichEditor::make('purpose')
                ->label('Tujuan')
                ->columnSpanFull(),
            Select::make('status')
                ->label('Status')
                ->options([
                    'menunggu' => 'Menunggu',
                    'diverifikasi' => 'Diverifikasi',
                    'perlu_perbaikan' => 'Perlu Perbaikan',
                    'diproses' => 'Diproses',
                    'disetujui' => 'Disetujui',
                    'selesai' => 'Selesai',
                    'ditolak' => 'Ditolak',
                ])
                ->required(),
            Textarea::make('operator_notes')
                ->label('Catatan Operator')
                ->rows(3),
            TextInput::make('official_letter_number')
                ->label('Nomor Surat Resmi')
                ->maxLength(255),
            FileUpload::make('generated_letter_path')
                ->label('Surat Terbit')
                ->disk('private')
                ->directory('uploads/service_requests')
                ->downloadable()
                ->openable(),
            Select::make('verified_by')
                ->label('Diverifikasi Oleh')
                ->relationship('verifier', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
            Select::make('approved_by')
                ->label('Disetujui Oleh')
                ->relationship('approver', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
            DateTimePicker::make('verified_at')
                ->label('Diverifikasi Pada'),
            DateTimePicker::make('approved_at')
                ->label('Disetujui Pada'),
            DateTimePicker::make('completed_at')
                ->label('Selesai Pada'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('registration_number')
                    ->label('Nomor Registrasi')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('service.name')
                    ->label('Layanan')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('verified_at')
                    ->label('Diverifikasi Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('registration_number')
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
            'index' => ListServiceRequests::route('/'),
        ];
    }
}
