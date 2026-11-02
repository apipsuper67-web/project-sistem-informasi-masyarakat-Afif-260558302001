<?php

namespace Database\Seeders;

use App\Models\Instansi;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriInstansi = [
            ['nama' => 'Jalan rusak', 'slug' => 'jalan-rusak', 'instansi' => 'dinas-pu', 'warna' => 'orange'],
            ['nama' => 'Lampu jalan mati', 'slug' => 'lampu-jalan-mati', 'instansi' => 'dinas-perhubungan', 'warna' => 'amber'],
            ['nama' => 'Sampah dan kebersihan', 'slug' => 'sampah-kebersihan', 'instansi' => 'dinas-lingkungan-hidup', 'warna' => 'green'],
            ['nama' => 'Air bersih', 'slug' => 'air-bersih', 'instansi' => 'perumda-air-minum', 'warna' => 'blue'],
            ['nama' => 'Pelayanan publik', 'slug' => 'pelayanan-publik', 'instansi' => 'dinas-pelayanan-publik', 'warna' => 'violet'],
        ];

        foreach ($kategoriInstansi as $data) {
            $instansiId = Instansi::query()->where('slug', $data['instansi'])->value('id');
            unset($data['instansi']);

            Kategori::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [...$data, 'instansi_id' => $instansiId, 'is_active' => true],
            );
        }
    }
}
