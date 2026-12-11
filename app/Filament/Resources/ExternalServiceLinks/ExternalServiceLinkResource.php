<?php

namespace App\Filament\Resources\ExternalServiceLinks;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ExternalServiceLinks\Pages\ListExternalServiceLinks;
use App\Models\ExternalServiceLink;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExternalServiceLinkResource extends BaseResource
{
    protected static ?string $model = ExternalServiceLink::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-link';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Integrasi Layanan';

    protected static ?int $navigationSort = 15;

    protected static ?string $permission = 'manage_settings';

    protected static ?string $modelLabel = 'Integrasi Layanan';

    protected static ?string $pluralModelLabel = 'Integrasi Layanan';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            TextInput::make('url')
                ->label('URL')
                ->url(),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric(),
            Toggle::make('is_active')
                ->label('Aktif'),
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
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->toggleable(),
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
            'index' => ListExternalServiceLinks::route('/'),
        ];
    }
}
