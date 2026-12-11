<?php

namespace App\Filament\Resources\ServiceRequirements;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ServiceRequirements\Pages\ListServiceRequirements;
use App\Models\ServiceRequirement;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServiceRequirementResource extends BaseResource
{
    protected static ?string $model = ServiceRequirement::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-check-badge';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'Persyaratan Layanan';

    protected static ?int $navigationSort = 2;

    protected static ?string $permission = 'manage_services';

    protected static ?string $modelLabel = 'Persyaratan Layanan';

    protected static ?string $pluralModelLabel = 'Persyaratan Layanan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('service_id')
                ->label('Layanan')
                ->relationship('service', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('requirement_name')
                ->label('Nama Persyaratan')
                ->maxLength(255),
            Textarea::make('notes')
                ->label('Catatan')
                ->rows(3),
            Toggle::make('is_mandatory')
                ->label('Wajib'),
            Toggle::make('requires_file_upload')
                ->label('Perlu Unggah Berkas'),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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
            'index' => ListServiceRequirements::route('/'),
        ];
    }
}
