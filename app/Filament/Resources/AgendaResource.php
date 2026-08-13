<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AgendaResource\Pages;
use App\Models\Agenda;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class AgendaResource extends Resource
{
    protected static ?string $model = Agenda::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';
    protected static string|\UnitEnum|null $navigationGroup = 'Informasi';
    protected static ?string $navigationLabel = 'Agenda';
    protected static ?string $modelLabel = 'Agenda';
    protected static ?string $pluralModelLabel = 'Agenda';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            \Filament\Schemas\Components\Section::make('Detail Agenda')->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, \Filament\Schemas\Components\Utilities\Set $set) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->unique(Agenda::class, 'slug', ignoreRecord: true),
                Forms\Components\TextInput::make('location')->label('Lokasi')->nullable(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options(['scheduled' => 'Terjadwal', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'])
                    ->default('scheduled')->required(),
                Forms\Components\DateTimePicker::make('start_at')->label('Waktu Mulai')->required(),
                Forms\Components\DateTimePicker::make('end_at')->label('Waktu Selesai')->nullable(),
            ])->columns(2),
            \Filament\Schemas\Components\Section::make('Deskripsi & Gambar')->schema([
                Forms\Components\Textarea::make('description')->label('Deskripsi')->rows(4)->nullable(),
                Forms\Components\FileUpload::make('image')
                    ->label('Gambar')
                    ->image()
                    ->directory('agenda')
                    ->nullable(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->label('Judul')->searchable()->limit(40),
            Tables\Columns\TextColumn::make('location')->label('Lokasi')->placeholder('—'),
            Tables\Columns\TextColumn::make('start_at')->label('Waktu Mulai')->dateTime('d M Y H:i')->sortable(),
            Tables\Columns\TextColumn::make('status')->label('Status')
                ->badge()
                ->color(fn ($state) => match ($state) {
                    'scheduled' => 'info', 'completed' => 'success', 'cancelled' => 'danger', default => 'gray',
                })
                ->formatStateUsing(fn ($state) => match ($state) {
                    'scheduled' => 'Terjadwal', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', default => $state,
                }),
        ])
        ->defaultSort('start_at', 'desc')
        ->actions([\Filament\Actions\EditAction::make(), \Filament\Actions\DeleteAction::make()])
        ->bulkActions([\Filament\Actions\BulkActionGroup::make([\Filament\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAgendas::route('/'),
            'create' => Pages\CreateAgenda::route('/create'),
            'edit'   => Pages\EditAgenda::route('/{record}/edit'),
        ];
    }
}
