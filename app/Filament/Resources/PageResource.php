<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document';
    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Halaman Statis';
    protected static ?string $modelLabel = 'Halaman';
    protected static ?string $pluralModelLabel = 'Halaman Statis';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('key')
                ->label('Kunci Halaman')
                ->required()
                ->unique(Page::class, 'key', ignoreRecord: true)
                ->helperText('Contoh: profil, sejarah, visi-misi')
                ->disabled(fn ($livewire) => !($livewire instanceof Pages\CreatePage)),

            Forms\Components\TextInput::make('title')
                ->label('Judul Halaman')
                ->required(),

            Forms\Components\FileUpload::make('featured_image')
                ->label('Gambar Header')
                ->image()
                ->directory('halaman')
                ->nullable(),

            Forms\Components\RichEditor::make('content')
                ->label('Konten Halaman')
                ->required()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('key')->label('Kunci')->searchable()->badge()->color('gray'),
            Tables\Columns\TextColumn::make('title')->label('Judul')->searchable(),
            Tables\Columns\TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y H:i')->sortable(),
        ])
        ->actions([\Filament\Actions\EditAction::make()])
        ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit'   => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
