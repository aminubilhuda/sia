<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Kurikulum;
use App\Models\TahunPelajaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    protected $model = Kelas::class;

    public function definition(): array
    {
        return [
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'kurikulum_id' => Kurikulum::factory(),
            'nama_kelas' => fake()->randomElement(['A', 'B', 'C']),
            'tingkat' => fake()->randomElement(['10', '11', '12']),
            'jurusan' => fake()->randomElement(['IPA', 'IPS', 'Bahasa']),
            'wali_kelas_id' => null,
            'kapasitas' => fake()->numberBetween(28, 36),
            'ruangan' => 'Ruang '.fake()->randomLetter().fake()->numberBetween(1, 20),
        ];
    }
}
