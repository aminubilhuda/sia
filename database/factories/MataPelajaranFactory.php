<?php

namespace Database\Factories;

use App\Models\Kurikulum;
use App\Models\MataPelajaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class MataPelajaranFactory extends Factory
{
    protected $model = MataPelajaran::class;

    public function definition(): array
    {
        return [
            'kurikulum_id' => Kurikulum::factory(),
            'kode' => fake()->unique()->lexify('MP-????'),
            'nama' => fake()->randomElement(['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Fisika', 'Kimia', 'Biologi', 'Sejarah', 'Geografi', 'Ekonomi', 'Sosiologi']),
            'kelompok' => fake()->randomElement(['A', 'B', 'C']),
            'tingkat' => fake()->randomElement(['10', '11', '12']),
            'jurusan' => fake()->randomElement(['IPA', 'IPS', 'Bahasa', null]),
            'jam_per_minggu' => fake()->numberBetween(2, 6),
            'kkm' => fake()->numberBetween(65, 78),
            'capaian_pembelajaran' => fake()->paragraph(),
            'is_active' => true,
        ];
    }
}
