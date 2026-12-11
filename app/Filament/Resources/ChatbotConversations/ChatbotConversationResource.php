<?php

namespace App\Filament\Resources\ChatbotConversations;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ChatbotConversations\Pages\ListChatbotConversations;
use App\Models\ChatbotConversation;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ChatbotConversationResource extends BaseResource
{
    protected static ?string $model = ChatbotConversation::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'Percakapan Chatbot';

    protected static ?int $navigationSort = 10;

    protected static ?string $permission = 'manage_chatbot';

    protected static ?string $modelLabel = 'Percakapan Chatbot';

    protected static ?string $pluralModelLabel = 'Percakapan Chatbot';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('session_token')
                ->label('Token Sesi')
                ->maxLength(255),
            TextInput::make('visitor_ip')
                ->label('IP Pengunjung')
                ->maxLength(255),
            DateTimePicker::make('started_at')
                ->label('Dimulai Pada'),
            DateTimePicker::make('last_message_at')
                ->label('Pesan Terakhir'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('started_at')
                    ->label('Dimulai Pada')
                    ->dateTime('d M Y H:i')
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
            'index' => ListChatbotConversations::route('/'),
        ];
    }
}
