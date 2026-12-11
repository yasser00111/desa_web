<?php

namespace App\Filament\Resources\PpidRequestHistories;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\PpidRequestHistories\Pages\ListPpidRequestHistories;
use App\Models\PpidRequestHistory;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PpidRequestHistoryResource extends BaseResource
{
    protected static ?string $model = PpidRequestHistory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'Riwayat PPID';

    protected static ?int $navigationSort = 11;

    protected static ?string $permission = 'process_ppid_requests';

    protected static ?string $modelLabel = 'Riwayat PPID';

    protected static ?string $pluralModelLabel = 'Riwayat PPID';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('ppid_request_id')
                ->label('Permohonan PPID')
                ->relationship('ppidRequest', 'request_number')
                ->searchable()
                ->preload(),
            TextInput::make('status')
                ->label('Status')
                ->maxLength(50),
            Textarea::make('note')
                ->label('Catatan')
                ->rows(3),
            Select::make('actor_id')
                ->label('Pelaku')
                ->relationship('actor', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
            DateTimePicker::make('recorded_at')
                ->label('Waktu Pencatatan'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ppidRequest.request_number')
                    ->label('Permohonan PPID')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('recorded_at')
                    ->label('Waktu Pencatatan')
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
            'index' => ListPpidRequestHistories::route('/'),
        ];
    }
}
