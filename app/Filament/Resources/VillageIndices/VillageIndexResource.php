<?php

namespace App\Filament\Resources\VillageIndices;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\VillageIndices\Pages\ListVillageIndices;
use App\Models\VillageIndex;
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

class VillageIndexResource extends BaseResource
{
    protected static ?string $model = VillageIndex::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-pie';

    protected static string|\UnitEnum|null $navigationGroup = 'Data Desa & SID';

    protected static ?string $navigationLabel = 'Indeks Desa';

    protected static ?int $navigationSort = 6;

    protected static ?string $permission = 'manage_village_indexes';

    protected static ?string $modelLabel = 'Indeks Desa';

    protected static ?string $pluralModelLabel = 'Indeks Desa';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('year')
                ->label('Tahun')
                ->numeric(),
            TextInput::make('index_type')
                ->label('Jenis Indeks')
                ->maxLength(255),
            TextInput::make('score')
                ->label('Skor')
                ->numeric(),
            TextInput::make('status_label')
                ->label('Label Status')
                ->maxLength(255),
            TextInput::make('iks_score')
                ->label('Skor IKS')
                ->numeric(),
            TextInput::make('ike_score')
                ->label('Skor IKE')
                ->numeric(),
            TextInput::make('ikl_score')
                ->label('Skor IKL')
                ->numeric(),
            Textarea::make('notes')
                ->label('Catatan')
                ->rows(3),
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
            'index' => ListVillageIndices::route('/'),
        ];
    }
}
