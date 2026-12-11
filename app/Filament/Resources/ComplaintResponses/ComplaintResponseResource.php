<?php

namespace App\Filament\Resources\ComplaintResponses;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ComplaintResponses\Pages\ListComplaintResponses;
use App\Models\ComplaintResponse;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ComplaintResponseResource extends BaseResource
{
    protected static ?string $model = ComplaintResponse::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'Tanggapan Pengaduan';

    protected static ?int $navigationSort = 9;

    protected static ?string $permission = 'manage_complaints';

    protected static ?string $modelLabel = 'Tanggapan Pengaduan';

    protected static ?string $pluralModelLabel = 'Tanggapan Pengaduan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('complaint_id')
                ->label('Pengaduan')
                ->relationship('complaint', 'title')
                ->searchable()
                ->preload(),
            Select::make('responder_id')
                ->label('Penanggap')
                ->relationship('responder', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
            TextInput::make('status_snapshot')
                ->label('Cuplikan Status')
                ->maxLength(255),
            RichEditor::make('response_text')
                ->label('Teks Tanggapan')
                ->columnSpanFull(),
            Toggle::make('is_public_to_reporter')
                ->label('Dapat Dilihat Pelapor'),
            DateTimePicker::make('responded_at')
                ->label('Ditanggapi Pada'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('complaint.title')
                    ->label('Pengaduan')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('responded_at')
                    ->label('Ditanggapi Pada')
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
            'index' => ListComplaintResponses::route('/'),
        ];
    }
}
