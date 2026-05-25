<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\TahunPelajaran;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NilaiFactory extends Factory
{
    protected $model = Nilai::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'mata_pelajaran_id' => MataPelajaran::factory(),
            'kelas_id' => Kelas::factory(),
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'semester' => fake()->randomElement(['ganjil', 'genap']),
            'komponen' => fake()->randomElement(['pengetahuan', 'keterampilan', 'sikap']),
            'nilai' => fake()->numberBetween(50, 100),
            'bobot' => fake()->numberBetween(10, 50),
            'keterangan' => fake()->optional()->sentence(),
            'input_oleh' => User::factory(),
        ];
    }
}
