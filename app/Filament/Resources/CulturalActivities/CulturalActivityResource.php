<?php

namespace App\Filament\Resources\CulturalActivities;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\CulturalActivities\Pages\ListCulturalActivities;
use App\Models\CulturalActivity;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CulturalActivityResource extends BaseResource
{
    protected static ?string $model = CulturalActivity::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-musical-note';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Budaya & Tradisi';

    protected static ?int $navigationSort = 10;

    protected static ?string $permission = 'manage_tourism_culture';

    protected static ?string $modelLabel = 'Budaya & Tradisi';

    protected static ?string $pluralModelLabel = 'Budaya & Tradisi';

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
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            TextInput::make('schedule_info')
                ->label('Informasi Jadwal')
                ->maxLength(255),
            TextInput::make('location')
                ->label('Lokasi')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            FileUpload::make('image_path')
                ->label('Gambar')
                ->disk('public')
                ->directory('uploads/cultural_activities')
                ->downloadable()
                ->openable()
                ->image(),
            TextInput::make('video_url')
                ->label('URL Video')
                ->url(),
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
            'index' => ListCulturalActivities::route('/'),
        ];
    }
}
