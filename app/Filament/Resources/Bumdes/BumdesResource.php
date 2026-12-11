<?php

namespace App\Filament\Resources\Bumdes;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Bumdes\Pages\ListBumdes;
use App\Models\Bumdes;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BumdesResource extends BaseResource
{
    protected static ?string $model = Bumdes::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static string|\UnitEnum|null $navigationGroup = 'Potensi & Ekonomi Desa';

    protected static ?string $navigationLabel = 'BUMDesa';

    protected static ?int $navigationSort = 7;

    protected static ?string $permission = 'manage_umkm_bumdes';

    protected static ?string $modelLabel = 'BUMDesa';

    protected static ?string $pluralModelLabel = 'BUMDesa';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->maxLength(255),
            TextInput::make('legal_number')
                ->label('Nomor Legalitas')
                ->maxLength(255),
            TextInput::make('director_name')
                ->label('Nama Direktur')
                ->maxLength(255),
            TextInput::make('established_year')
                ->label('Tahun Berdiri')
                ->numeric(),
            TextInput::make('capital_amount')
                ->label('Jumlah Modal')
                ->numeric()
                ->prefix('Rp'),
            TextInput::make('annual_revenue')
                ->label('Pendapatan Tahunan')
                ->numeric()
                ->prefix('Rp'),
            TextInput::make('pad_contribution')
                ->label('Kontribusi PAD')
                ->numeric()
                ->prefix('Rp'),
            RichEditor::make('description')
                ->label('Deskripsi')
                ->columnSpanFull(),
            FileUpload::make('logo_path')
                ->label('Logo')
                ->disk('public')
                ->directory('uploads/bumdes')
                ->downloadable()
                ->openable()
                ->image(),
            Select::make('verification_status')
                ->label('Status Verifikasi')
                ->options([
                    'demo' => 'DEMO',
                    'draft' => 'Draft',
                    'verified' => 'Terverifikasi',
                ])
                ->default('demo'),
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
                TextColumn::make('verification_status')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->searchable(),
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
            'index' => ListBumdes::route('/'),
        ];
    }
}
