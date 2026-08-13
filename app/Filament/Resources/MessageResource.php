<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MessageResource\Pages;
use App\Models\Message;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class MessageResource extends Resource
{
    protected static ?string $model = Message::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-envelope';
    protected static string|\UnitEnum|null $navigationGroup = 'Konten Publik';
    protected static ?string $navigationLabel = 'Pesan Masyarakat';
    protected static ?string $modelLabel = 'Pesan';
    protected static ?string $pluralModelLabel = 'Pesan Masyarakat';
    protected static ?int $navigationSort = 4;

    public static function getNavigationBadge(): ?string
    {
        return (string) Message::where('status', 'new')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            \Filament\Schemas\Components\Section::make('Detail Pesan')->schema([
                Forms\Components\TextInput::make('name')->label('Nama Pengirim')->disabled(),
                Forms\Components\TextInput::make('contact')->label('Kontak')->disabled(),
                Forms\Components\TextInput::make('subject')->label('Subjek')->disabled(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options(['new' => 'Baru', 'in_progress' => 'Diproses', 'resolved' => 'Selesai', 'spam' => 'Spam'])
                    ->required(),
            ])->columns(2),
            \Filament\Schemas\Components\Section::make('Isi Pesan')->schema([
                Forms\Components\Textarea::make('message')->label('Pesan')->disabled()->rows(5),
                Forms\Components\Textarea::make('internal_note')->label('Catatan Internal')->rows(3)->nullable(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('Nama')->searchable(),
            Tables\Columns\TextColumn::make('subject')->label('Subjek')->limit(40)->searchable(),
            Tables\Columns\TextColumn::make('status')->label('Status')->badge()
                ->color(fn ($state) => match ($state) {
                    'new' => 'info', 'in_progress' => 'warning', 'resolved' => 'success', 'spam' => 'danger', default => 'gray',
                })
                ->formatStateUsing(fn ($state) => match ($state) {
                    'new' => 'Baru', 'in_progress' => 'Diproses', 'resolved' => 'Selesai', 'spam' => 'Spam', default => $state,
                }),
            Tables\Columns\TextColumn::make('created_at')->label('Diterima')->dateTime('d M Y H:i')->sortable(),
        ])
        ->defaultSort('created_at', 'desc')
        ->filters([
            Tables\Filters\SelectFilter::make('status')
                ->options(['new' => 'Baru', 'in_progress' => 'Diproses', 'resolved' => 'Selesai', 'spam' => 'Spam']),
        ])
        ->actions([\Filament\Actions\EditAction::make()->label('Lihat/Ubah'), \Filament\Actions\DeleteAction::make()])
        ->bulkActions([\Filament\Actions\BulkActionGroup::make([\Filament\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMessages::route('/'),
            'edit'  => Pages\EditMessage::route('/{record}/edit'),
        ];
    }
}
