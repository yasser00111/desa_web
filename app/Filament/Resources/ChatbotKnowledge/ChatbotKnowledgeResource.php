<?php

namespace App\Filament\Resources\ChatbotKnowledge;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ChatbotKnowledge\Pages\ListChatbotKnowledge;
use App\Models\ChatbotKnowledge;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ChatbotKnowledgeResource extends BaseResource
{
    protected static ?string $model = ChatbotKnowledge::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cpu-chip';

    protected static string|\UnitEnum|null $navigationGroup = 'Partisipasi & Asisten';

    protected static ?string $navigationLabel = 'Basis Pengetahuan Chatbot';

    protected static ?int $navigationSort = 8;

    protected static ?string $permission = 'manage_chatbot';

    protected static ?string $modelLabel = 'Basis Pengetahuan Chatbot';

    protected static ?string $pluralModelLabel = 'Basis Pengetahuan Chatbot';

    protected static ?string $recordTitleAttribute = 'topic';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('topic')
                ->label('Topik')
                ->maxLength(255),
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            Textarea::make('keywords')
                ->label('Kata Kunci')
                ->rows(3),
            RichEditor::make('answer')
                ->label('Jawaban')
                ->columnSpanFull(),
            TextInput::make('source_reference')
                ->label('Referensi Sumber')
                ->maxLength(255),
            TextInput::make('related_url')
                ->label('URL Terkait')
                ->url(),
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
                TextColumn::make('topic')
                    ->label('Topik')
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
            ->defaultSort('topic')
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
            'index' => ListChatbotKnowledge::route('/'),
        ];
    }
}
