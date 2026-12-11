<?php

namespace App\Filament\Resources\BudgetDocuments;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\BudgetDocuments\Pages\ListBudgetDocuments;
use App\Models\BudgetDocument;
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

class BudgetDocumentResource extends BaseResource
{
    protected static ?string $model = BudgetDocument::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Dokumen APBDes';

    protected static ?int $navigationSort = 6;

    protected static ?string $permission = 'manage_budgets';

    protected static ?string $modelLabel = 'Dokumen APBDes';

    protected static ?string $pluralModelLabel = 'Dokumen APBDes';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('budget_id')
                ->label('APBDes')
                ->relationship('budget', 'title')
                ->searchable()
                ->preload(),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            TextInput::make('document_number')
                ->label('Nomor Dokumen')
                ->maxLength(255),
            DatePicker::make('document_date')
                ->label('Tanggal Dokumen'),
            FileUpload::make('file_path')
                ->label('Berkas')
                ->disk('public')
                ->directory('uploads/budget_documents')
                ->downloadable()
                ->openable(),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            TextInput::make('download_count')
                ->label('Jumlah Unduhan')
                ->maxLength(255),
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
                TextColumn::make('budget.title')
                    ->label('APBDes')
                    ->searchable()
                    ->sortable()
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
            'index' => ListBudgetDocuments::route('/'),
        ];
    }
}
