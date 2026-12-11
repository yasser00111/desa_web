<?php

namespace App\Filament\Resources\VillageDataRecords;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageDataRecords\Pages\ListVillageDataRecords;
use App\Models\VillageDataRecord;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VillageDataRecordResource extends BaseResource
{
    protected static ?string $model = VillageDataRecord::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-circle-stack';

    protected static string|\UnitEnum|null $navigationGroup = 'Data Desa & SID';

    protected static ?string $navigationLabel = 'Data SID';

    protected static ?int $navigationSort = 4;

    protected static ?string $permission = 'manage_sid_data';

    protected static ?string $modelLabel = 'Data SID';

    protected static ?string $pluralModelLabel = 'Data SID';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_data_category_id')
                ->label('Kategori Data SID')
                ->relationship('category', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('year')
                ->label('Tahun')
                ->numeric(),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            TextInput::make('metric_key')
                ->label('Kunci Metrik')
                ->maxLength(255),
            TextInput::make('metric_value')
                ->label('Nilai Metrik')
                ->numeric(),
            TextInput::make('unit')
                ->label('Unit')
                ->maxLength(255),
            Textarea::make('metadata')
                ->label('Metadata (JSON)')
                ->rows(4)
                ->json(),
            TextInput::make('source')
                ->label('Sumber')
                ->maxLength(255),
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
                TextColumn::make('category.name')
                    ->label('Kategori Data SID')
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
            'index' => ListVillageDataRecords::route('/'),
        ];
    }
}
