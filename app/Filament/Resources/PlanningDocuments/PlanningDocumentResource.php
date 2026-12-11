<?php

namespace App\Filament\Resources\PlanningDocuments;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\PlanningDocuments\Pages\ListPlanningDocuments;
use App\Models\PlanningDocument;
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

class PlanningDocumentResource extends BaseResource
{
    protected static ?string $model = PlanningDocument::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Dokumen Perencanaan';

    protected static ?int $navigationSort = 7;

    protected static ?string $permission = 'manage_planning_documents';

    protected static ?string $modelLabel = 'Dokumen Perencanaan';

    protected static ?string $pluralModelLabel = 'Dokumen Perencanaan';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('document_type')
                ->label('Jenis Dokumen')
                ->options([
                    'RPJM_DESA' => 'RPJM Desa',
                    'RKP_DESA' => 'RKP Desa',
                    'APBDES' => 'APBDes',
                    'PERDES' => 'Peraturan Desa',
                    'PERKADES' => 'Peraturan Kepala Desa',
                    'LAPORAN_REALISASI' => 'Laporan Realisasi',
                    'LAPORAN_KINERJA' => 'Laporan Kinerja',
                    'DOKUMEN_MUSYAWARAH' => 'Dokumen Musyawarah',
                    'LAINNYA' => 'Dokumen Lainnya',
                ]),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            TextInput::make('document_number')
                ->label('Nomor Dokumen')
                ->maxLength(255),
            TextInput::make('year')
                ->label('Tahun')
                ->numeric(),
            DatePicker::make('published_date')
                ->label('Tanggal Terbit'),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            FileUpload::make('file_path')
                ->label('Berkas')
                ->disk('public')
                ->directory('uploads/planning_documents')
                ->downloadable()
                ->openable(),
            TextInput::make('download_count')
                ->label('Jumlah Unduhan')
                ->maxLength(255),
            Toggle::make('is_published')
                ->label('Dipublikasikan'),
            Select::make('verification_status')
                ->label('Status Verifikasi')
                ->options([
                    'demo' => 'DEMO',
                    'draft' => 'Draft',
                    'verified' => 'Terverifikasi',
                ])
                ->default('demo'),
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
                TextColumn::make('verification_status')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->searchable(),
                IconColumn::make('is_published')
                    ->label('Dipublikasikan')
                    ->boolean()
                    ->toggleable(),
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
            'index' => ListPlanningDocuments::route('/'),
        ];
    }
}
