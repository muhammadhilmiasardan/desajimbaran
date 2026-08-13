<?php

namespace Database\Seeders;

use App\Models\Official;
use Illuminate\Database\Seeder;

class OfficialsSeeder extends Seeder
{
    public function run(): void
    {
        $officials = [
            ['position' => 'Kepala Desa',              'name' => 'Krismianto, S.Sos.', 'sort_order' => 1],
            ['position' => 'Sekretaris Desa',          'name' => 'Samudi',              'sort_order' => 2],
            ['position' => 'Bendahara Desa',           'name' => 'Paryanto',            'sort_order' => 3],
            ['position' => 'Kaur Umum dan Perencanaan','name' => 'Darmadi',             'sort_order' => 4],
            ['position' => 'Kasi Pemerintahan',        'name' => 'Alip Dwi',            'sort_order' => 5],
            ['position' => 'Kasi Pelayanan',           'name' => 'Arrief Nasikhun',     'sort_order' => 6],
            ['position' => 'Kasi Kesejahteraan',       'name' => 'Ngateman',            'sort_order' => 7],
            ['position' => 'Kepala Dusun Jimbaran',    'name' => 'Fitria Afri',         'sort_order' => 8],
            ['position' => 'Kepala Dusun Krasak',      'name' => 'Agus Purwoko',        'sort_order' => 9],
            ['position' => 'Kepala Dusun Manggung',    'name' => 'Nur Cholisin',        'sort_order' => 10],
            ['position' => 'Kepala Dusun Blater Lor',  'name' => 'Asrofi',              'sort_order' => 11],
            ['position' => 'Kepala Dusun Blater Kidul','name' => 'Suliman',             'sort_order' => 12],
            ['position' => 'Staf Teknis',              'name' => 'Rosida Awalia',       'sort_order' => 13],
            ['position' => 'Staf Teknis',              'name' => 'Anni Rosidah',        'sort_order' => 14],
        ];

        foreach ($officials as $official) {
            Official::updateOrCreate(
                ['name' => $official['name'], 'position' => $official['position']],
                array_merge($official, ['is_active' => true])
            );
        }

        $this->command->info('Perangkat Desa seeded: ' . count($officials) . ' orang.');
    }
}
