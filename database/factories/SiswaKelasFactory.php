<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\TahunPelajaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaKelasFactory extends Factory
{
    protected $model = SiswaKelas::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'kelas_id' => Kelas::factory(),
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'semester' => fake()->randomElement(['ganjil', 'genap']),
            'nomor_absen' => fake()->numberBetween(1, 36),
            'status' => fake()->randomElement(['aktif', 'pindah', 'lulus', 'drop_out']),
            'tanggal_masuk_kelas' => fake()->date(),
        ];
    }
}
