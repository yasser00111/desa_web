<?php

namespace App\Filament\Resources\PublicInformationCategories;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\PublicInformationCategories\Pages\ListPublicInformationCategories;
use App\Models\PublicInformationCategory;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PublicInformationCategoryResource extends BaseResource
{
    protected static ?string $model = PublicInformationCategory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-folder-open';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Kategori Informasi PPID';

    protected static ?int $navigationSort = 12;

    protected static ?string $permission = 'manage_ppid_documents';

    protected static ?string $modelLabel = 'Kategori Informasi PPID';

    protected static ?string $pluralModelLabel = 'Kategori Informasi PPID';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),
            Select::make('classification')
                ->label('Klasifikasi')
                ->options([
                    'berkala' => 'Berkala',
                    'serta_merta' => 'Serta-Merta',
                    'setiap_saat' => 'Setiap Saat',
                    'dikecualikan' => 'Dikecualikan',
                ]),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('classification')
                    ->label('Klasifikasi')
                    ->badge()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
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
            'index' => ListPublicInformationCategories::route('/'),
        ];
    }
}
