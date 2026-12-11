<?php

namespace App\Filament\Resources\VillageHistories;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageHistories\Pages\ListVillageHistories;
use App\Models\VillageHistory;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VillageHistoryResource extends BaseResource
{
    protected static ?string $model = VillageHistory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    protected static string|\UnitEnum|null $navigationGroup = 'Profil & Pemerintahan';

    protected static ?string $navigationLabel = 'Sejarah Desa';

    protected static ?int $navigationSort = 3;

    protected static ?string $permission = 'manage_village_history';

    protected static ?string $modelLabel = 'Sejarah Desa';

    protected static ?string $pluralModelLabel = 'Sejarah Desa';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_id')
                ->label('Desa')
                ->relationship('village', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            TextInput::make('period_year')
                ->label('Tahun Periode')
                ->maxLength(255),
            RichEditor::make('content')
                ->label('Konten')
                ->columnSpanFull(),
            FileUpload::make('photo_path')
                ->label('Foto')
                ->disk('public')
                ->directory('uploads/village_histories')
                ->downloadable()
                ->openable()
                ->image(),
            TextInput::make('source')
                ->label('Sumber')
                ->maxLength(255),
            TextInput::make('author')
                ->label('Penulis')
                ->maxLength(255),
            DateTimePicker::make('published_at')
                ->label('Dipublikasikan Pada'),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric(),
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
                TextColumn::make('village.name')
                    ->label('Desa')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('verification_status')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->searchable(),
                IconColumn::make('is_demo')
                    ->label('Data DEMO')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('published_at')
                    ->label('Dipublikasikan Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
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
            'index' => ListVillageHistories::route('/'),
        ];
    }
}
