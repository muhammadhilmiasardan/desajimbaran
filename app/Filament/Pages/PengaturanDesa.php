<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class PengaturanDesa extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Pengaturan Website';
    protected static ?string $title = 'Pengaturan Website Desa';
    protected static ?int $navigationSort = 3;

    public function getView(): string
    {
        return 'filament.pages.pengaturan-desa';
    }

    public array $data = [];

    public function mount(): void
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->schema([
                \Filament\Schemas\Components\Tabs::make('Pengaturan')->tabs([

                    Forms\Components\Tabs\Tab::make('Identitas Desa')
                        ->icon('heroicon-o-building-office')
                        ->schema([
                            Forms\Components\TextInput::make('nama_desa')->label('Nama Desa')->required(),
                            Forms\Components\TextInput::make('nama_kecamatan')->label('Nama Kecamatan')->required(),
                            Forms\Components\TextInput::make('nama_kabupaten')->label('Nama Kabupaten')->required(),
                            Forms\Components\TextInput::make('nama_provinsi')->label('Nama Provinsi')->required(),
                        ])->columns(2),

                    Forms\Components\Tabs\Tab::make('Kontak')
                        ->icon('heroicon-o-phone')
                        ->schema([
                            Forms\Components\Textarea::make('alamat')->label('Alamat Kantor')->rows(3)->columnSpanFull(),
                            Forms\Components\TextInput::make('telepon')->label('Nomor Telepon')->nullable(),
                            Forms\Components\TextInput::make('email')->label('Email Desa')->email()->nullable(),
                            Forms\Components\TextInput::make('jam_pelayanan')->label('Jam Pelayanan')->nullable(),
                            Forms\Components\TextInput::make('maps_url')->label('Tautan Google Maps')->url()->nullable(),
                        ])->columns(2),

                    Forms\Components\Tabs\Tab::make('Media Sosial')
                        ->icon('heroicon-o-share')
                        ->schema([
                            Forms\Components\TextInput::make('instagram')->label('Instagram')->placeholder('@username'),
                            Forms\Components\TextInput::make('tiktok')->label('TikTok')->placeholder('@username'),
                            Forms\Components\TextInput::make('facebook')->label('Facebook')->placeholder('URL atau username'),
                            Forms\Components\TextInput::make('youtube')->label('YouTube')->placeholder('URL channel'),
                        ])->columns(2),

                    Forms\Components\Tabs\Tab::make('Profil Kepala Desa')
                        ->icon('heroicon-o-user')
                        ->schema([
                            Forms\Components\TextInput::make('nama_kepala_desa')->label('Nama Kepala Desa'),
                            Forms\Components\Textarea::make('sambutan_kepala_desa')
                                ->label('Sambutan Kepala Desa')
                                ->rows(5)
                                ->columnSpanFull(),
                        ])->columns(2),

                    Forms\Components\Tabs\Tab::make('Statistik Desa')
                        ->icon('heroicon-o-chart-bar')
                        ->schema([
                            Forms\Components\TextInput::make('jumlah_penduduk')->label('Jumlah Penduduk')->nullable(),
                            Forms\Components\TextInput::make('jumlah_kk')->label('Jumlah KK')->nullable(),
                            Forms\Components\TextInput::make('jumlah_dusun')->label('Jumlah Dusun')->nullable(),
                            Forms\Components\TextInput::make('luas_wilayah')->label('Luas Wilayah (Ha)')->nullable(),
                        ])->columns(2),

                ])->columnSpanFull(),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::set($key, $value ?? '');
        }

        Notification::make()
            ->title('Pengaturan berhasil disimpan.')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            \Filament\Schemas\Components\Actions\Action::make('save')
                ->label('Simpan Pengaturan')
                ->submit('save'),
        ];
    }
}
