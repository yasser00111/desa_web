<?php

namespace App\Filament\Resources\PotentialCategories;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\PotentialCategories\Pages\ListPotentialCategories;
use App\Models\PotentialCategory;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PotentialCategoryResource extends BaseResource
{
    protected static ?string $model = PotentialCategory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Kategori Potensi';

    protected static ?int $navigationSort = 1;

    protected static ?string $permission = 'manage_potentials';

    protected static ?string $modelLabel = 'Kategori Potensi';

    protected static ?string $pluralModelLabel = 'Kategori Potensi';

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
            TextInput::make('sector')
                ->label('Sektor')
                ->maxLength(255),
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
            'index' => ListPotentialCategories::route('/'),
        ];
    }
}
