<?php

namespace App\Filament\Resources\AgricultureGroups;

use App\Filament\Resources\AgricultureGroups\Pages\ListAgricultureGroups;
use App\Filament\Resources\BaseResource;
use App\Models\AgricultureGroup;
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

class AgricultureGroupResource extends BaseResource
{
    protected static ?string $model = AgricultureGroup::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Kelompok Tani';

    protected static ?int $navigationSort = 3;

    protected static ?string $permission = 'manage_agriculture';

    protected static ?string $modelLabel = 'Kelompok Tani';

    protected static ?string $pluralModelLabel = 'Kelompok Tani';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('sector')
                ->label('Sektor')
                ->maxLength(255),
            TextInput::make('leader_name')
                ->label('Nama Ketua')
                ->maxLength(255),
            TextInput::make('hamlet')
                ->label('Dusun')
                ->maxLength(255),
            TextInput::make('member_count')
                ->label('Jumlah Anggota')
                ->maxLength(255),
            Textarea::make('focus_commodity')
                ->label('Komoditas Unggulan')
                ->rows(3),
            RichEditor::make('empowerment_program')
                ->label('Program Pemberdayaan')
                ->columnSpanFull(),
            Toggle::make('is_demo')
                ->label('Data DEMO'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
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
            ->defaultSort('name')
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
            'index' => ListAgricultureGroups::route('/'),
        ];
    }
}
