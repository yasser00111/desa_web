<?php

namespace App\Filament\Resources\DevelopmentProgress;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\DevelopmentProgress\Pages\ListDevelopmentProgress;
use App\Models\DevelopmentProgress;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DevelopmentProgressResource extends BaseResource
{
    protected static ?string $model = DevelopmentProgress::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Progres Pembangunan';

    protected static ?int $navigationSort = 9;

    protected static ?string $permission = 'manage_development_projects';

    protected static ?string $modelLabel = 'Progres Pembangunan';

    protected static ?string $pluralModelLabel = 'Progres Pembangunan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('development_project_id')
                ->label('Proyek Pembangunan')
                ->relationship('project', 'name')
                ->searchable()
                ->preload(),
            DatePicker::make('report_date')
                ->label('Tanggal Laporan'),
            TextInput::make('physical_percentage')
                ->label('Persentase Fisik')
                ->numeric(),
            TextInput::make('financial_percentage')
                ->label('Persentase Keuangan')
                ->numeric(),
            Textarea::make('notes')
                ->label('Catatan')
                ->rows(3),
            Select::make('reported_by')
                ->label('Dilaporkan Oleh')
                ->relationship('reporter', 'name')
                ->searchable()
                ->preload(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('project.name')
                    ->label('Proyek Pembangunan')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('reporter.name')
                    ->label('Dilaporkan Oleh')
                    ->searchable()
                    ->sortable()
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
            'index' => ListDevelopmentProgress::route('/'),
        ];
    }
}
