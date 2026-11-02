<?php

namespace Database\Factories;

use App\Models\Instansi;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LaporanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pelapor_id' => User::factory(),
            'kategori_id' => Kategori::query()->inRandomOrder()->value('id'),
            'instansi_id' => Instansi::query()->inRandomOrder()->value('id'),
            'judul' => fake()->sentence(5),
            'deskripsi' => fake()->paragraph(),
            'tanggal' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'lokasi' => fake()->address(),
            'latitude' => fake()->latitude(-11, 6.2),
            'longitude' => fake()->longitude(95, 141),
            'status' => 'diterima',
        ];
    }
}
