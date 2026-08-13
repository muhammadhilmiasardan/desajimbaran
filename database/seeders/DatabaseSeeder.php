<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Superadmin awal
        User::updateOrCreate(
            ['email' => 'admin@desajimbaran.id'],
            [
                'name'      => 'Superadmin Desa Jimbaran',
                'password'  => Hash::make('DesaJimbaran2026!'),
                'role'      => 'superadmin',
                'is_active' => true,
            ]
        );

        $this->call([
            SettingsSeeder::class,
            OfficialsSeeder::class,
            PagesSeeder::class,
        ]);
    }
}
