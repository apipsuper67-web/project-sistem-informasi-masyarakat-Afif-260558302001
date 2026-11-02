<?php

namespace Database\Seeders;

use App\Models\Instansi;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => 'Password123!',
                'email_verified_at' => now(),
                'role' => 'admin',
            ],
        );

        $instansi = Instansi::query()->where('slug', 'dinas-pu')->firstOrFail();

        User::query()->firstOrCreate(
            ['email' => 'petugas@gmail.com'],
            [
                'name' => 'Petugas Instansi',
                'password' => 'Password123!',
                'email_verified_at' => now(),
                'role' => 'petugas',
                'instansi_id' => $instansi->id,
            ],
        );
    }
}
