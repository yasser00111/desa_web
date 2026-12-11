<?php

namespace App\Filament\Resources\CompetitionEvaluations;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\CompetitionEvaluations\Pages\ListCompetitionEvaluations;
use App\Models\CompetitionEvaluation;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompetitionEvaluationResource extends BaseResource
{
    protected static ?string $model = CompetitionEvaluation::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-check-circle';

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem & Evaluasi Lomba';

    protected static ?string $navigationLabel = 'Hasil Evaluasi Lomba';

    protected static ?int $navigationSort = 9;

    protected static ?string $permission = 'manage_competition_evaluation';

    protected static ?string $modelLabel = 'Hasil Evaluasi Lomba';

    protected static ?string $pluralModelLabel = 'Hasil Evaluasi Lomba';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('competition_indicator_id')
                ->label('Indikator Lomba')
                ->relationship('indicator', 'name')
                ->searchable()
                ->preload(),
            Select::make('status')
                ->label('Status')
                ->options([
                    'belum_tersedia' => 'Belum Tersedia',
                    'belum_lengkap' => 'Belum Lengkap',
                    'lengkap' => 'Lengkap',
                    'perlu_verifikasi' => 'Perlu Verifikasi',
                ])
                ->required(),
            Textarea::make('evidence_notes')
                ->label('Catatan Bukti')
                ->rows(3),
            Textarea::make('recommendation')
                ->label('Rekomendasi')
                ->rows(3),
            Toggle::make('external_verified')
                ->label('Terverifikasi Eksternal'),
            Select::make('verified_by')
                ->label('Diverifikasi Oleh')
                ->relationship('verifier', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
            DateTimePicker::make('last_checked_at')
                ->label('Terakhir Diperiksa'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('indicator.name')
                    ->label('Indikator Lomba')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('last_checked_at')
                    ->label('Terakhir Diperiksa')
                    ->dateTime('d M Y H:i')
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
            'index' => ListCompetitionEvaluations::route('/'),
        ];
    }
}
