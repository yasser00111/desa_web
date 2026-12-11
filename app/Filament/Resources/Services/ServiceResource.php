<?php

namespace App\Filament\Resources\Services;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Models\Service;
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

class ServiceResource extends BaseResource
{
    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'Layanan Publik';

    protected static ?int $navigationSort = 1;

    protected static ?string $permission = 'manage_services';

    protected static ?string $modelLabel = 'Layanan Publik';

    protected static ?string $pluralModelLabel = 'Layanan Publik';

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
            TextInput::make('code')
                ->label('Kode')
                ->maxLength(255),
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            RichEditor::make('summary')
                ->label('Ringkasan')
                ->columnSpanFull(),
            RichEditor::make('sop_description')
                ->label('Deskripsi SOP')
                ->columnSpanFull(),
            TextInput::make('official_fee')
                ->label('Biaya Resmi')
                ->numeric()
                ->prefix('Rp'),
            TextInput::make('estimated_duration')
                ->label('Estimasi Durasi')
                ->maxLength(255),
            TextInput::make('icon_name')
                ->label('Nama Ikon')
                ->maxLength(255),
            Toggle::make('is_online_enabled')
                ->label('Layanan Online Aktif'),
            Toggle::make('is_active')
                ->label('Aktif'),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric(),
            Toggle::make('is_demo')
                ->label('Data DEMO'),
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
            'index' => ListServices::route('/'),
        ];
    }
}
