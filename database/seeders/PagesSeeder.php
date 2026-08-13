<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'key'     => 'profil',
                'title'   => 'Profil Desa Jimbaran',
                'content' => '<p>Desa Jimbaran merupakan salah satu desa yang terletak di Kecamatan Bandungan, Kabupaten Semarang, Jawa Tengah. Desa ini dikelilingi oleh pemandangan alam yang asri dan memiliki potensi unggulan di berbagai bidang.</p><p><em>Konten profil desa akan diperbarui oleh perangkat desa.</em></p>',
            ],
            [
                'key'     => 'sejarah',
                'title'   => 'Sejarah Desa Jimbaran',
                'content' => '<p>Sejarah Desa Jimbaran akan diisi oleh perangkat desa bersama tim KKN berdasarkan sumber historis yang valid.</p>',
            ],
            [
                'key'     => 'visi-misi',
                'title'   => 'Visi dan Misi Desa Jimbaran',
                'content' => '<p><strong>Visi:</strong> Akan diisi setelah data diperoleh dari pemerintah desa.</p><p><strong>Misi:</strong> Akan diisi setelah data diperoleh dari pemerintah desa.</p>',
            ],
            [
                'key'     => 'geografis',
                'title'   => 'Kondisi Geografis',
                'content' => '<p>Data kondisi geografis Desa Jimbaran akan diperbarui.</p>',
            ],
            [
                'key'     => 'demografi',
                'title'   => 'Data Demografi',
                'content' => '<p>Data demografi Desa Jimbaran akan diperbarui.</p>',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['key' => $page['key']], $page);
        }

        $this->command->info('Halaman statis seeded: ' . count($pages) . ' halaman.');
    }
}
