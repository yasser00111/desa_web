<?php

namespace App\Filament\Resources\ChatbotMessages;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ChatbotMessages\Pages\ListChatbotMessages;
use App\Models\ChatbotMessage;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ChatbotMessageResource extends BaseResource
{
    protected static ?string $model = ChatbotMessage::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'Pesan Chatbot';

    protected static ?int $navigationSort = 11;

    protected static ?string $permission = 'manage_chatbot';

    protected static ?string $modelLabel = 'Pesan Chatbot';

    protected static ?string $pluralModelLabel = 'Pesan Chatbot';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('chatbot_conversation_id')
                ->label('Percakapan Chatbot')
                ->relationship('conversation', 'id')
                ->searchable()
                ->preload(),
            TextInput::make('sender')
                ->label('Pengirim')
                ->maxLength(255),
            Textarea::make('message')
                ->label('Pesan')
                ->rows(3),
            Textarea::make('references')
                ->label('Referensi (JSON)')
                ->rows(4)
                ->json(),
            TextInput::make('matched_official_source')
                ->label('Sumber Resmi yang Cocok')
                ->numeric(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('conversation.id')
                    ->label('Percakapan Chatbot')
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
            'index' => ListChatbotMessages::route('/'),
        ];
    }
}
