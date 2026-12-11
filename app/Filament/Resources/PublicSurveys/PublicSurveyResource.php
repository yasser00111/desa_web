<?php

namespace App\Filament\Resources\PublicSurveys;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\PublicSurveys\Pages\ListPublicSurveys;
use App\Models\PublicSurvey;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PublicSurveyResource extends BaseResource
{
    protected static ?string $model = PublicSurvey::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'Survei Masyarakat';

    protected static ?int $navigationSort = 2;

    protected static ?string $permission = 'manage_surveys_meetings';

    protected static ?string $modelLabel = 'Survei Masyarakat';

    protected static ?string $pluralModelLabel = 'Survei Masyarakat';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),
            TextInput::make('survey_type')
                ->label('Jenis Survei')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            DatePicker::make('start_date')
                ->label('Tanggal Mulai'),
            DatePicker::make('end_date')
                ->label('Tanggal Selesai'),
            Toggle::make('is_active')
                ->label('Aktif'),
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
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->toggleable(),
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
            'index' => ListPublicSurveys::route('/'),
        ];
    }
}
