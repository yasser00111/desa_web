<?php

namespace App\Filament\Resources\CompetitionAspects;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\CompetitionAspects\Pages\ListCompetitionAspects;
use App\Models\CompetitionAspect;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompetitionAspectResource extends BaseResource
{
    protected static ?string $model = CompetitionAspect::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-trophy';

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem & Evaluasi Lomba';

    protected static ?string $navigationLabel = 'Aspek Evaluasi Lomba';

    protected static ?int $navigationSort = 7;

    protected static ?string $permission = 'manage_competition_evaluation';

    protected static ?string $modelLabel = 'Aspek Evaluasi Lomba';

    protected static ?string $pluralModelLabel = 'Aspek Evaluasi Lomba';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('code')
                ->label('Kode')
                ->maxLength(255),
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('weight_percentage')
                ->label('Bobot (%)')
                ->numeric(),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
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
            'index' => ListCompetitionAspects::route('/'),
        ];
    }
}
