<?php

namespace App\Filament\Resources\News;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\News\Pages\ListNews;
use App\Models\News;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NewsResource extends BaseResource
{
    protected static ?string $model = News::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static string|\UnitEnum|null $navigationGroup = 'Berita, Agenda & Multimedia';

    protected static ?string $navigationLabel = 'Berita';

    protected static ?int $navigationSort = 1;

    protected static ?string $permission = 'manage_news';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('news_category_id')
                ->label('Kategori Berita')
                ->relationship('category', 'name')
                ->searchable()
                ->preload(),
            Select::make('author_id')
                ->label('Penulis')
                ->relationship('author', 'name')
                ->searchable()
                ->preload()
                ->default(fn () => auth()->id()),
            TextInput::make('author_name')
                ->label('Nama Penulis')
                ->maxLength(255),
            TextInput::make('title')
                ->label('Judul')
                ->maxLength(255),
            TextInput::make('slug')
                ->label('Slug')
                ->maxLength(255),
            Textarea::make('excerpt')
                ->label('Ringkasan')
                ->rows(3),
            RichEditor::make('content')
                ->label('Konten')
                ->columnSpanFull(),
            FileUpload::make('thumbnail_path')
                ->label('Gambar Mini')
                ->disk('public')
                ->directory('uploads/news')
                ->downloadable()
                ->openable()
                ->image(),
            Textarea::make('gallery_paths')
                ->label('Daftar Foto Galeri (JSON)')
                ->rows(4)
                ->json(),
            TextInput::make('video_url')
                ->label('URL Video')
                ->url(),
            TextInput::make('seo_title')
                ->label('Judul SEO')
                ->maxLength(255),
            TextInput::make('seo_description')
                ->label('Deskripsi SEO')
                ->maxLength(255),
            Select::make('status')
                ->label('Status')
                ->options([
                    'draft' => 'Draft',
                    'published' => 'Dipublikasikan',
                ])
                ->required(),
            Toggle::make('is_featured')
                ->label('Unggulan'),
            TextInput::make('view_count')
                ->label('Jumlah Dilihat')
                ->maxLength(255),
            DateTimePicker::make('published_at')
                ->label('Dipublikasikan Pada'),
            Toggle::make('is_demo')
                ->label('Data DEMO'),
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
                TextColumn::make('category.name')
                    ->label('Kategori Berita')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
                IconColumn::make('is_featured')
                    ->label('Unggulan')
                    ->boolean()
                    ->toggleable(),
                IconColumn::make('is_demo')
                    ->label('Data DEMO')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('published_at')
                    ->label('Dipublikasikan Pada')
                    ->dateTime('d M Y H:i')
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
            'index' => ListNews::route('/'),
        ];
    }
}
