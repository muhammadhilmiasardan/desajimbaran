<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentResource\Pages;
use App\Models\Document;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';
    protected static string|\UnitEnum|null $navigationGroup = 'Konten Publik';
    protected static ?string $navigationLabel = 'Dokumen';
    protected static ?string $modelLabel = 'Dokumen';
    protected static ?string $pluralModelLabel = 'Dokumen';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            \Filament\Schemas\Components\Section::make('Informasi Dokumen')->schema([
                Forms\Components\TextInput::make('title')->label('Judul')->required(),
                Forms\Components\Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'peraturan'    => 'Peraturan Desa',
                        'laporan'      => 'Laporan',
                        'administrasi' => 'Administrasi',
                        'pengumuman'   => 'Pengumuman',
                        'lainnya'      => 'Lainnya',
                    ])
                    ->required(),
                Forms\Components\DateTimePicker::make('published_at')->label('Tanggal Publikasi')->nullable(),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                Forms\Components\Textarea::make('description')->label('Deskripsi')->rows(3)->nullable()->columnSpanFull(),
            ])->columns(2),
            \Filament\Schemas\Components\Section::make('File')->schema([
                Forms\Components\FileUpload::make('file_path')
                    ->label('File Dokumen')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ])
                    ->maxSize(10240)
                    ->directory('dokumen-publik')
                    ->required()
                    ->storeFileNamesIn('original_filename'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->label('Judul')->searchable()->limit(45),
            Tables\Columns\TextColumn::make('category')->label('Kategori')->badge()
                ->formatStateUsing(fn ($state) => match ($state) {
                    'peraturan' => 'Peraturan', 'laporan' => 'Laporan',
                    'administrasi' => 'Administrasi', 'pengumuman' => 'Pengumuman', default => 'Lainnya',
                }),
            Tables\Columns\TextColumn::make('original_filename')->label('Nama File')->limit(30)->placeholder('—'),
            Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            Tables\Columns\TextColumn::make('published_at')->label('Publikasi')->date('d M Y')->placeholder('—')->sortable(),
        ])
        ->defaultSort('created_at', 'desc')
        ->filters([
            Tables\Filters\SelectFilter::make('category')
                ->options(['peraturan' => 'Peraturan', 'laporan' => 'Laporan', 'administrasi' => 'Administrasi', 'pengumuman' => 'Pengumuman', 'lainnya' => 'Lainnya']),
            Tables\Filters\TernaryFilter::make('is_active')->label('Status Aktif'),
        ])
        ->actions([\Filament\Actions\EditAction::make(), \Filament\Actions\DeleteAction::make()])
        ->bulkActions([\Filament\Actions\BulkActionGroup::make([\Filament\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDocuments::route('/'),
            'create' => Pages\CreateDocument::route('/create'),
            'edit'   => Pages\EditDocument::route('/{record}/edit'),
        ];
    }
}
