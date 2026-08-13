<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VillagePotentialResource\Pages;
use App\Models\VillagePotential;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class VillagePotentialResource extends Resource
{
    protected static ?string $model = VillagePotential::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';
    protected static string|\UnitEnum|null $navigationGroup = 'Konten Publik';
    protected static ?string $navigationLabel = 'Potensi Desa';
    protected static ?string $modelLabel = 'Potensi Desa';
    protected static ?string $pluralModelLabel = 'Potensi Desa';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            \Filament\Schemas\Components\Section::make('Informasi Potensi')->schema([
                Forms\Components\TextInput::make('name')->label('Nama')->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, \Filament\Schemas\Components\Utilities\Set $set) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')->label('Slug')->required()
                    ->unique(VillagePotential::class, 'slug', ignoreRecord: true),
                Forms\Components\Select::make('category')
                    ->label('Kategori')
                    ->options(['umkm' => 'UMKM', 'pertanian' => 'Pertanian', 'wisata' => 'Wisata', 'produk_unggulan' => 'Produk Unggulan'])
                    ->required(),
                Forms\Components\TextInput::make('contact')->label('Kontak')->nullable(),
                Forms\Components\Toggle::make('is_featured')->label('Unggulan')->default(false),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                Forms\Components\Textarea::make('address')->label('Alamat')->rows(2)->nullable()->columnSpanFull(),
                Forms\Components\RichEditor::make('description')->label('Deskripsi')->required()->columnSpanFull(),
            ])->columns(2),
            \Filament\Schemas\Components\Section::make('Gambar')->schema([
                Forms\Components\FileUpload::make('image')->label('Gambar')->image()->directory('potensi-desa')->nullable(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')->label('Gambar')->square(),
            Tables\Columns\TextColumn::make('name')->label('Nama')->searchable(),
            Tables\Columns\TextColumn::make('category')->label('Kategori')->badge()
                ->formatStateUsing(fn ($s) => match ($s) {
                    'umkm' => 'UMKM', 'pertanian' => 'Pertanian', 'wisata' => 'Wisata', default => 'Produk Unggulan',
                }),
            Tables\Columns\IconColumn::make('is_featured')->label('Unggulan')->boolean(),
            Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
        ])
        ->actions([\Filament\Actions\EditAction::make(), \Filament\Actions\DeleteAction::make()])
        ->bulkActions([\Filament\Actions\BulkActionGroup::make([\Filament\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListVillagePotentials::route('/'),
            'create' => Pages\CreateVillagePotential::route('/create'),
            'edit'   => Pages\EditVillagePotential::route('/{record}/edit'),
        ];
    }
}
