<?php

namespace App\Filament\Resources\PopulationStatistics;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\PopulationStatistics\Pages\ListPopulationStatistics;
use App\Models\PopulationStatistic;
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

class PopulationStatisticResource extends BaseResource
{
    protected static ?string $model = PopulationStatistic::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|\UnitEnum|null $navigationGroup = 'Data Desa & SID';

    protected static ?string $navigationLabel = 'Statistik Penduduk';

    protected static ?int $navigationSort = 2;

    protected static ?string $permission = 'manage_statistics';

    protected static ?string $modelLabel = 'Statistik Penduduk';

    protected static ?string $pluralModelLabel = 'Statistik Penduduk';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('village_id')
                ->label('Desa')
                ->relationship('village', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('year')
                ->label('Tahun')
                ->numeric(),
            TextInput::make('total_population')
                ->label('Total Penduduk')
                ->maxLength(255),
            TextInput::make('male_count')
                ->label('Jumlah Laki-laki')
                ->maxLength(255),
            TextInput::make('female_count')
                ->label('Jumlah Perempuan')
                ->maxLength(255),
            TextInput::make('household_count')
                ->label('Jumlah KK')
                ->maxLength(255),
            Textarea::make('age_groups')
                ->label('Kelompok Usia (JSON)')
                ->rows(4)
                ->json(),
            Textarea::make('education_levels')
                ->label('Tingkat Pendidikan (JSON)')
                ->rows(4)
                ->json(),
            Textarea::make('occupations')
                ->label('Pekerjaan (JSON)')
                ->rows(4)
                ->json(),
            Textarea::make('economic_conditions')
                ->label('Kondisi Ekonomi (JSON)')
                ->rows(4)
                ->json(),
            Textarea::make('health_indicators')
                ->label('Indikator Kesehatan (JSON)')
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
            'index' => ListPopulationStatistics::route('/'),
        ];
    }
}
