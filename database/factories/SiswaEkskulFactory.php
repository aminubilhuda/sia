<?php

namespace Database\Factories;

use App\Models\Ekstrakurikuler;
use App\Models\Siswa;
use App\Models\SiswaEkskul;
use App\Models\TahunPelajaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaEkskulFactory extends Factory
{
    protected $model = SiswaEkskul::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'ekstrakurikuler_id' => Ekstrakurikuler::factory(),
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'semester' => fake()->randomElement(['ganjil', 'genap']),
            'nilai' => fake()->randomElement(['A', 'B', 'C', 'D', null]),
            'deskripsi' => fake()->sentence(),
        ];
    }
}
