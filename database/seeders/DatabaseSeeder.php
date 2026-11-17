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
            'no_hp' => '089900',
            'password' => '123',
        ]);

        User::create([
            'role' => 'kasir',
            'nama' => 'Arfa',
            'no_hp' => '080000',
            'password' => '123',
        ]);
    }
}
