<?php

namespace App\Filament\Resources\ServiceProcedures;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ServiceProcedures\Pages\ListServiceProcedures;
use App\Models\ServiceProcedure;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServiceProcedureResource extends BaseResource
{
    protected static ?string $model = ServiceProcedure::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-numbered-list';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'SOP Layanan';

    protected static ?int $navigationSort = 3;

    protected static ?string $permission = 'manage_services';

    protected static ?string $modelLabel = 'SOP Layanan';

    protected static ?string $pluralModelLabel = 'SOP Layanan';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('service_id')
                ->label('Layanan')
                ->relationship('service', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('step_number')
                ->label('Nomor Langkah')
                ->numeric(),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            TextInput::make('actor')
                ->label('Pelaku')
                ->maxLength(255),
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
                TextColumn::make('service.name')
                    ->label('Layanan')
                    ->searchable()
                    ->sortable()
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
            'index' => ListServiceProcedures::route('/'),
        ];
    }
}
