<?php

namespace App\Filament\Resources\SurveyQuestions;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\SurveyQuestions\Pages\ListSurveyQuestions;
use App\Models\SurveyQuestion;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SurveyQuestionResource extends BaseResource
{
    protected static ?string $model = SurveyQuestion::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'Pertanyaan Survei';

    protected static ?int $navigationSort = 3;

    protected static ?string $permission = 'manage_surveys_meetings';

    protected static ?string $modelLabel = 'Pertanyaan Survei';

    protected static ?string $pluralModelLabel = 'Pertanyaan Survei';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('public_survey_id')
                ->label('Survei')
                ->relationship('survey', 'title')
                ->searchable()
                ->preload(),
            TextInput::make('question_text')
                ->label('Teks Pertanyaan')
                ->maxLength(255),
            Select::make('question_type')
                ->label('Jenis Pertanyaan')
                ->options([
                    'choice' => 'Pilihan',
                    'rating' => 'Rating',
                    'text' => 'Teks',
                ]),
            Textarea::make('options')
                ->label('Pilihan (JSON)')
                ->rows(4)
                ->json(),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('survey.title')
                    ->label('Survei')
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
            'index' => ListSurveyQuestions::route('/'),
        ];
    }
}
