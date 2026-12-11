<?php

namespace App\Filament\Resources\ServiceTemplates;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\ServiceTemplates\Pages\ListServiceTemplates;
use App\Models\ServiceTemplate;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServiceTemplateResource extends BaseResource
{
    protected static ?string $model = ServiceTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|\UnitEnum|null $navigationGroup = 'Pelayanan & PPID';

    protected static ?string $navigationLabel = 'Template Surat';

    protected static ?int $navigationSort = 4;

    protected static ?string $permission = 'manage_services';

    protected static ?string $modelLabel = 'Template Surat';

    protected static ?string $pluralModelLabel = 'Template Surat';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('service_id')
                ->label('Layanan')
                ->relationship('service', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('template_name')
                ->label('Nama Template')
                ->maxLength(255),
            TextInput::make('letter_number_format')
                ->label('Format Nomor Surat')
                ->maxLength(255),
            Textarea::make('html_template')
                ->label('Template HTML')
                ->rows(3),
            Toggle::make('is_active')
                ->label('Aktif'),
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
            'index' => ListServiceTemplates::route('/'),
        ];
    }
}
