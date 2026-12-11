<?php

namespace App\Filament\Resources\ServiceStatusHistories;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ServiceStatusHistories\Pages\ListServiceStatusHistories;
use App\Models\ServiceStatusHistory;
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

class ServiceStatusHistoryResource extends BaseResource
{
    protected static ?string $model = ServiceStatusHistory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'Riwayat Status Permohonan';

    protected static ?int $navigationSort = 7;

    protected static ?string $permission = 'process_service_requests';

    protected static ?string $modelLabel = 'Riwayat Status Permohonan';

    protected static ?string $pluralModelLabel = 'Riwayat Status Permohonan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('service_request_id')
                ->label('Permohonan Surat')
                ->relationship('serviceRequest', 'registration_number')
                ->searchable()
                ->preload(),
            TextInput::make('status')
                ->label('Status')
                ->maxLength(50),
            Textarea::make('note')
                ->label('Catatan')
                ->rows(3),
            Select::make('changed_by')
                ->label('Diubah Oleh')
                ->relationship('changer', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
            DateTimePicker::make('changed_at')
                ->label('Diubah Pada'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('serviceRequest.registration_number')
                    ->label('Permohonan Surat')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('changed_at')
                    ->label('Diubah Pada')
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
            'index' => ListServiceStatusHistories::route('/'),
        ];
    }
}
