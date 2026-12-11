<?php

namespace App\Filament\Resources\DevelopmentProjects;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\DevelopmentProjects\Pages\ListDevelopmentProjects;
use App\Models\DevelopmentProject;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DevelopmentProjectResource extends BaseResource
{
    protected static ?string $model = DevelopmentProject::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static string|\UnitEnum|null $navigationGroup = 'Transparansi & Pembangunan';

    protected static ?string $navigationLabel = 'Proyek Pembangunan';

    protected static ?int $navigationSort = 8;

    protected static ?string $permission = 'manage_development_projects';

    protected static ?string $modelLabel = 'Proyek Pembangunan';

    protected static ?string $pluralModelLabel = 'Proyek Pembangunan';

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
            TextInput::make('location')
                ->label('Lokasi')
                ->maxLength(255),
            TextInput::make('funding_source')
                ->label('Sumber Dana')
                ->maxLength(255),
            TextInput::make('budget_amount')
                ->label('Jumlah Anggaran')
                ->numeric()
                ->prefix('Rp'),
            TextInput::make('execution_year')
                ->label('Tahun Pelaksanaan')
                ->numeric(),
            TextInput::make('executor')
                ->label('Pelaksana')
                ->maxLength(255),
            TextInput::make('work_target')
                ->label('Target Kerja')
                ->maxLength(255),
            TextInput::make('progress_percentage')
                ->label('Persentase Progres')
                ->numeric(),
            Select::make('status')
                ->label('Status')
                ->options([
                    'direncanakan' => 'Direncanakan',
                    'berjalan' => 'Berjalan',
                    'selesai' => 'Selesai',
                    'ditunda' => 'Ditunda',
                ])
                ->required(),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            TextInput::make('latitude')
                ->label('Lintang')
                ->numeric()
                ->step('0.0000001'),
            TextInput::make('longitude')
                ->label('Bujur')
                ->numeric()
                ->step('0.0000001'),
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
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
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
            'index' => ListDevelopmentProjects::route('/'),
        ];
    }
}
