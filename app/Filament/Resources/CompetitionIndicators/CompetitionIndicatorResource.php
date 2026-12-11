<?php

namespace App\Filament\Resources\CompetitionIndicators;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\CompetitionIndicators\Pages\ListCompetitionIndicators;
use App\Models\CompetitionIndicator;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompetitionIndicatorResource extends BaseResource
{
    protected static ?string $model = CompetitionIndicator::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem & Evaluasi Lomba';

    protected static ?string $navigationLabel = 'Indikator Evaluasi';

    protected static ?int $navigationSort = 8;

    protected static ?string $permission = 'manage_competition_evaluation';

    protected static ?string $modelLabel = 'Indikator Evaluasi';

    protected static ?string $pluralModelLabel = 'Indikator Evaluasi';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('competition_aspect_id')
                ->label('Aspek Lomba')
                ->relationship('aspect', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('code')
                ->label('Kode')
                ->maxLength(255),
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            Toggle::make('requires_external_verification')
                ->label('Perlu Verifikasi Eksternal'),
            TextInput::make('auto_check_key')
                ->label('Kunci Pemeriksaan Otomatis')
                ->maxLength(255),
            Textarea::make('verification_guidance')
                ->label('Panduan Verifikasi')
                ->rows(3),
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
                TextColumn::make('aspect.name')
                    ->label('Aspek Lomba')
                    ->searchable()
                    ->sortable()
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
            'index' => ListCompetitionIndicators::route('/'),
        ];
    }
}
