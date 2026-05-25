<?php

namespace Database\Factories;

use App\Models\Kurikulum;
use Illuminate\Database\Eloquent\Factories\Factory;

class KurikulumFactory extends Factory
{
    protected $model = Kurikulum::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->words(2, true),
            'kode' => fake()->unique()->lexify('KUR-????'),
            'deskripsi' => fake()->sentence(),
            'tipe_penilaian' => fake()->randomElement(['k13', 'merdeka']),
            'tipe_rapor' => fake()->randomElement(['deskripsi', 'angka', 'predikat']),
            'komponen_nilai' => ['pengetahuan', 'keterampilan', 'sikap'],
            'bobot_nilai' => ['pengetahuan' => 40, 'keterampilan' => 30, 'sikap' => 30],
            'is_active' => true,
        ];
    }
}
