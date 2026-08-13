<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Identitas Desa
            ['key' => 'nama_desa',      'value' => 'Desa Jimbaran',           'type' => 'text',  'label' => 'Nama Desa',         'group' => 'identitas'],
            ['key' => 'nama_kecamatan', 'value' => 'Kecamatan Bandungan',      'type' => 'text',  'label' => 'Nama Kecamatan',    'group' => 'identitas'],
            ['key' => 'nama_kabupaten', 'value' => 'Kabupaten Semarang',        'type' => 'text',  'label' => 'Nama Kabupaten',    'group' => 'identitas'],
            ['key' => 'nama_provinsi',  'value' => 'Jawa Tengah',              'type' => 'text',  'label' => 'Nama Provinsi',     'group' => 'identitas'],

            // Kontak
            ['key' => 'alamat',         'value' => 'Jl. Jimbaran Tegalpanas No.1, Kluwihan, Jimbaran, Kec. Bandungan, Kab. Semarang, Jawa Tengah 50661', 'type' => 'text', 'label' => 'Alamat Kantor', 'group' => 'kontak'],
            ['key' => 'telepon',        'value' => '',                          'type' => 'text',  'label' => 'Nomor Telepon',     'group' => 'kontak'],
            ['key' => 'email',          'value' => '',                          'type' => 'text',  'label' => 'Email',             'group' => 'kontak'],
            ['key' => 'jam_pelayanan',  'value' => 'Senin – Jumat, 08.00–15.00 WIB', 'type' => 'text', 'label' => 'Jam Pelayanan', 'group' => 'kontak'],
            ['key' => 'maps_url',       'value' => 'https://maps.app.goo.gl/jimbaran', 'type' => 'text', 'label' => 'Tautan Google Maps', 'group' => 'kontak'],

            // Media Sosial
            ['key' => 'instagram',      'value' => '@jimbaran_bersahaja',       'type' => 'text',  'label' => 'Instagram',         'group' => 'sosmed'],
            ['key' => 'tiktok',         'value' => '@jimbaranbersahaja',         'type' => 'text',  'label' => 'TikTok',            'group' => 'sosmed'],
            ['key' => 'facebook',       'value' => '',                           'type' => 'text',  'label' => 'Facebook',          'group' => 'sosmed'],
            ['key' => 'youtube',        'value' => '',                           'type' => 'text',  'label' => 'YouTube',           'group' => 'sosmed'],

            // Kepala Desa
            ['key' => 'nama_kepala_desa',     'value' => 'Krismianto, S.Sos.', 'type' => 'text', 'label' => 'Nama Kepala Desa',     'group' => 'profil'],
            ['key' => 'sambutan_kepala_desa', 'value' => 'Selamat datang di Website Resmi Desa Jimbaran. Kami berkomitmen untuk memberikan pelayanan terbaik dan informasi yang transparan bagi seluruh masyarakat Desa Jimbaran.',
                'type' => 'text', 'label' => 'Sambutan Kepala Desa', 'group' => 'profil'],

            // Footer
            ['key' => 'teks_footer',    'value' => '© ' . date('Y') . ' Desa Jimbaran. Hak cipta dilindungi undang-undang.', 'type' => 'text', 'label' => 'Teks Footer', 'group' => 'tampilan'],

            // Statistik ringkas
            ['key' => 'jumlah_penduduk',   'value' => '',  'type' => 'text', 'label' => 'Jumlah Penduduk',    'group' => 'statistik'],
            ['key' => 'jumlah_kk',         'value' => '',  'type' => 'text', 'label' => 'Jumlah KK',          'group' => 'statistik'],
            ['key' => 'jumlah_dusun',      'value' => '5', 'type' => 'text', 'label' => 'Jumlah Dusun',       'group' => 'statistik'],
            ['key' => 'luas_wilayah',      'value' => '',  'type' => 'text', 'label' => 'Luas Wilayah (Ha)',  'group' => 'statistik'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        $this->command->info('Settings seeded: ' . count($settings) . ' entri.');
    }
}
