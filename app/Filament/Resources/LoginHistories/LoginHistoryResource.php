<?php

namespace App\Filament\Resources\LoginHistories;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\LoginHistories\Pages\ListLoginHistories;
use App\Models\LoginHistory;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LoginHistoryResource extends BaseResource
{
    protected static ?string $model = LoginHistory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem & Evaluasi Lomba';

    protected static ?string $navigationLabel = 'Riwayat Login';

    protected static ?int $navigationSort = 4;

    protected static ?string $permission = 'view_audit_logs';

    protected static ?string $modelLabel = 'Riwayat Login';

    protected static ?string $pluralModelLabel = 'Riwayat Login';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')
                ->label('Pengguna')
                ->relationship('user', 'name')
                ->searchable()
                ->preload(),
            TextInput::make('email')
                ->label('Email')
                ->maxLength(255),
            TextInput::make('ip_address')
                ->label('Alamat IP')
                ->maxLength(255),
            Textarea::make('user_agent')
                ->label('User Agent')
                ->rows(3),
            TextInput::make('status')
                ->label('Status')
                ->maxLength(50),
            TextInput::make('mfa_used')
                ->label('Menggunakan MFA')
                ->numeric(),
            DateTimePicker::make('logged_in_at')
                ->label('Waktu Login'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Pengguna')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('logged_in_at')
                    ->label('Waktu Login')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLoginHistories::route('/'),
        ];
    }
}
