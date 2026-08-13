<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-photo';
    protected static string|\UnitEnum|null $navigationGroup = 'Konten Publik';
    protected static ?string $navigationLabel = 'Galeri';
    protected static ?string $modelLabel = 'Album Galeri';
    protected static ?string $pluralModelLabel = 'Galeri';
    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            \Filament\Schemas\Components\Section::make('Informasi Album')->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul Album')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, \Filament\Schemas\Components\Utilities\Set $set) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->unique(Gallery::class, 'slug', ignoreRecord: true),
                Forms\Components\DatePicker::make('event_date')->label('Tanggal Acara')->nullable(),
                Forms\Components\Select::make('dusun')
                    ->label('Dusun')
                    ->options([
                        'Dusun Jimbaran'    => 'Dusun Jimbaran',
                        'Dusun Krasak'      => 'Dusun Krasak',
                        'Dusun Manggung'    => 'Dusun Manggung',
                        'Dusun Blater Lor'  => 'Dusun Blater Lor',
                        'Dusun Blater Kidul'=> 'Dusun Blater Kidul',
                    ])
                    ->nullable()
                    ->placeholder('— Pilih Dusun —'),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                Forms\Components\Textarea::make('description')->label('Deskripsi')->rows(3)->nullable()->columnSpanFull(),
            ])->columns(2),
            \Filament\Schemas\Components\Section::make('Cover Album')->schema([
                Forms\Components\FileUpload::make('cover_image')
                    ->label('Foto Cover')
                    ->image()
                    ->directory('galeri/covers')
                    ->nullable(),
            ]),
            \Filament\Schemas\Components\Section::make('Foto Album')->schema([
                Forms\Components\Repeater::make('images')
                    ->relationship()
                    ->label('Daftar Foto')
                    ->schema([
                        Forms\Components\FileUpload::make('image_path')
                            ->label('Foto')
                            ->image()
                            ->directory('galeri/foto')
                            ->required(),
                        Forms\Components\TextInput::make('caption')
                            ->label('Keterangan')
                            ->nullable(),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(3)
                    ->addActionLabel('Tambah Foto')
                    ->collapsible(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('cover_image')->label('Cover')->square(),
            Tables\Columns\TextColumn::make('title')->label('Judul Album')->searchable(),
            Tables\Columns\TextColumn::make('dusun')->label('Dusun')->badge()->color('success')->placeholder('—')->sortable(),
            Tables\Columns\TextColumn::make('event_date')->label('Tanggal')->date('d M Y')->placeholder('—')->sortable(),
            Tables\Columns\TextColumn::make('images_count')->counts('images')->label('Jumlah Foto')->badge()->color('info'),
            Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
        ])
        ->defaultSort('created_at', 'desc')
        ->actions([\Filament\Actions\EditAction::make(), \Filament\Actions\DeleteAction::make()])
        ->bulkActions([\Filament\Actions\BulkActionGroup::make([\Filament\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit'   => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
