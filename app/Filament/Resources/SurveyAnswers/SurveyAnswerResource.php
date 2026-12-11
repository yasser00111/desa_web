<?php

namespace App\Filament\Resources\SurveyAnswers;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\SurveyAnswers\Pages\ListSurveyAnswers;
use App\Models\SurveyAnswer;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SurveyAnswerResource extends BaseResource
{
    protected static ?string $model = SurveyAnswer::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'Jawaban Survei';

    protected static ?int $navigationSort = 4;

    protected static ?string $permission = 'manage_surveys_meetings';

    protected static ?string $modelLabel = 'Jawaban Survei';

    protected static ?string $pluralModelLabel = 'Jawaban Survei';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('survey_question_id')
                ->label('Pertanyaan Survei')
                ->relationship('question', 'id')
                ->searchable()
                ->preload(),
            TextInput::make('respondent_token')
                ->label('Token Responden')
                ->maxLength(255),
            Textarea::make('answer_value')
                ->label('Nilai Jawaban')
                ->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question.id')
                    ->label('Pertanyaan Survei')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSurveyAnswers::route('/'),
        ];
    }
}
