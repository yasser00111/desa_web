<?php

namespace App\Filament\Resources\ChatbotFaqs;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ChatbotFaqs\Pages\ListChatbotFaqs;
use App\Models\ChatbotFaq;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ChatbotFaqResource extends BaseResource
{
    protected static ?string $model = ChatbotFaq::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'FAQ Chatbot';

    protected static ?int $navigationSort = 9;

    protected static ?string $permission = 'manage_chatbot';

    protected static ?string $modelLabel = 'FAQ Chatbot';

    protected static ?string $pluralModelLabel = 'FAQ Chatbot';

    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('question')
                ->label('Pertanyaan')
                ->maxLength(255),
            RichEditor::make('answer')
                ->label('Jawaban')
                ->columnSpanFull(),
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            TextInput::make('related_url')
                ->label('URL Terkait')
                ->url(),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric(),
            Toggle::make('is_active')
                ->label('Aktif'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')
                    ->label('Pertanyaan')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('question')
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
            'index' => ListChatbotFaqs::route('/'),
        ];
    }
}
