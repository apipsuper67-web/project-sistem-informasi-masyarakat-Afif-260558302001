<?php

namespace Database\Seeders;

use App\Models\Instansi;
use Illuminate\Database\Seeder;

class InstansiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['nama' => 'Dinas Pekerjaan Umum', 'slug' => 'dinas-pu', 'wilayah' => 'Seluruh wilayah'],
            ['nama' => 'Dinas Perhubungan', 'slug' => 'dinas-perhubungan', 'wilayah' => 'Seluruh wilayah'],
            ['nama' => 'Dinas Lingkungan Hidup', 'slug' => 'dinas-lingkungan-hidup', 'wilayah' => 'Seluruh wilayah'],
            ['nama' => 'Perusahaan Air Minum Daerah', 'slug' => 'perumda-air-minum', 'wilayah' => 'Seluruh wilayah'],
            ['nama' => 'Dinas Pelayanan Publik', 'slug' => 'dinas-pelayanan-publik', 'wilayah' => 'Seluruh wilayah'],
        ] as $data) {
            Instansi::query()->updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
