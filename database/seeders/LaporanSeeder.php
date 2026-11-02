<?php

namespace Database\Seeders;

use App\Models\Laporan;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        if (Laporan::query()->exists()) {
            return;
        }

        Laporan::factory()->count(20)->create();
    }
}
