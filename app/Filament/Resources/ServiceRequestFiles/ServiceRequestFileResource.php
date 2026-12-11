<?php

namespace App\Filament\Resources\ServiceRequestFiles;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ServiceRequestFiles\Pages\ListServiceRequestFiles;
use App\Models\ServiceRequestFile;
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

class ServiceRequestFileResource extends BaseResource
{
    protected static ?string $model = ServiceRequestFile::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-paper-clip';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'Berkas Permohonan';

    protected static ?int $navigationSort = 6;

    protected static ?string $permission = 'process_service_requests';

    protected static ?string $modelLabel = 'Berkas Permohonan';

    protected static ?string $pluralModelLabel = 'Berkas Permohonan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('service_request_id')
                ->label('Permohonan Surat')
                ->relationship('serviceRequest', 'registration_number')
                ->searchable()
                ->preload(),
            TextInput::make('document_label')
                ->label('Label Dokumen')
                ->maxLength(255),
            TextInput::make('original_filename')
                ->label('Nama Berkas Asli')
                ->maxLength(255),
            TextInput::make('storage_disk')
                ->label('Disk Penyimpanan')
                ->maxLength(255),
            FileUpload::make('file_path')
                ->label('Berkas')
                ->disk('private')
                ->directory('uploads/service_request_files')
                ->downloadable()
                ->openable(),
            TextInput::make('mime_type')
                ->label('Tipe MIME')
                ->maxLength(255),
            TextInput::make('file_size')
                ->label('Ukuran Berkas')
                ->numeric(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('serviceRequest.registration_number')
                    ->label('Permohonan Surat')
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
            'index' => ListServiceRequestFiles::route('/'),
        ];
    }
}
