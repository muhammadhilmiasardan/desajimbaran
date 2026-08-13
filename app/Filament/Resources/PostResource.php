<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use App\Models\PostCategory;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';
    protected static string|\UnitEnum|null $navigationGroup = 'Konten Publik';
    protected static ?string $navigationLabel = 'Berita';
    protected static ?string $modelLabel = 'Berita';
    protected static ?string $pluralModelLabel = 'Berita';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            \Filament\Schemas\Components\Section::make('Informasi Berita')->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, \Filament\Schemas\Components\Utilities\Set $set) =>
                        $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->unique(Post::class, 'slug', ignoreRecord: true)
                    ->maxLength(255),
                Forms\Components\Select::make('category_id')
                    ->label('Kategori')
                    ->options(PostCategory::pluck('name', 'id'))
                    ->searchable()
                    ->nullable(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options(['draft' => 'Draft', 'published' => 'Terbit', 'archived' => 'Arsip'])
                    ->default('draft')
                    ->required(),
                Forms\Components\DateTimePicker::make('published_at')
                    ->label('Tanggal Terbit')
                    ->nullable(),
            ])->columns(2),

            \Filament\Schemas\Components\Section::make('Konten')->schema([
                Forms\Components\Textarea::make('excerpt')
                    ->label('Ringkasan')
                    ->rows(3)
                    ->maxLength(500)
                    ->nullable(),
                Forms\Components\RichEditor::make('content')
                    ->label('Isi Berita')
                    ->required()
                    ->toolbarButtons(['bold','italic','underline','strike','h2','h3','bulletList','orderedList','blockquote','link','undo','redo'])
                    ->columnSpanFull(),
            ]),

            \Filament\Schemas\Components\Section::make('Gambar')->schema([
                Forms\Components\FileUpload::make('featured_image')
                    ->label('Gambar Utama')
                    ->image()
                    ->directory('berita')
                    ->nullable(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('featured_image')->label('Gambar')->square(),
            Tables\Columns\TextColumn::make('title')->label('Judul')->searchable()->sortable()->limit(50),
            Tables\Columns\TextColumn::make('category.name')->label('Kategori')->badge()->color('info')->placeholder('—'),
            Tables\Columns\TextColumn::make('status')->label('Status')->badge()
                ->color(fn ($state) => match ($state) {
                    'draft' => 'gray', 'published' => 'success', 'archived' => 'warning', default => 'gray',
                })
                ->formatStateUsing(fn ($state) => match ($state) {
                    'draft' => 'Draft', 'published' => 'Terbit', 'archived' => 'Arsip', default => $state,
                }),
            Tables\Columns\TextColumn::make('published_at')->label('Terbit')->dateTime('d M Y')->sortable()->placeholder('—'),
            Tables\Columns\TextColumn::make('author.name')->label('Penulis')->placeholder('—'),
        ])
        ->defaultSort('created_at', 'desc')
        ->filters([
            Tables\Filters\SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Terbit', 'archived' => 'Arsip']),
            Tables\Filters\SelectFilter::make('category_id')->label('Kategori')->options(PostCategory::pluck('name', 'id')),
        ])
        ->actions([\Filament\Actions\EditAction::make(), \Filament\Actions\DeleteAction::make()])
        ->bulkActions([\Filament\Actions\BulkActionGroup::make([\Filament\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit'   => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
