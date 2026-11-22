<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'role' => 'manager',
            'nama' => 'Rani',
            'no_hp' => '0899007711',
            'password' => '12345678',
            'wajib_ganti_pw' => false,
        ]);

        User::create([
            'role' => 'kasir',
            'nama' => 'Ardi',
            'no_hp' => '0800007711',
            'password' => '12345678',
            'wajib_ganti_pw' => false,
        ]);

        User::create([
            'role' => 'pelanggan',
            'nama' => 'Ezar',
            'no_hp' => '08993754765',
            'password' => '12345678',
            'wajib_ganti_pw' => false,
        ]);
    }
}
