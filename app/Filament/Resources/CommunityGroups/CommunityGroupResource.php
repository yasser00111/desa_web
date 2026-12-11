<?php

namespace App\Filament\Resources\CommunityGroups;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\CommunityGroups\Pages\ListCommunityGroups;
use App\Models\CommunityGroup;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CommunityGroupResource extends BaseResource
{
    protected static ?string $model = CommunityGroup::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'Kelompok Masyarakat';

    protected static ?int $navigationSort = 11;

    protected static ?string $permission = 'manage_tourism_culture';

    protected static ?string $modelLabel = 'Kelompok Masyarakat';

    protected static ?string $pluralModelLabel = 'Kelompok Masyarakat';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('category')
                ->label('Kategori')
                ->maxLength(255),
            TextInput::make('leader_name')
                ->label('Nama Ketua')
                ->maxLength(255),
            TextInput::make('member_count')
                ->label('Jumlah Anggota')
                ->maxLength(255),
            RichEditor::make('activities')
                ->label('Aktivitas')
                ->columnSpanFull(),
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
                TextColumn::make('name')
                    ->label('Nama')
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
            'index' => ListCommunityGroups::route('/'),
        ];
    }
}
