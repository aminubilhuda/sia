<?php

namespace Database\Factories;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\TahunPelajaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class JadwalPelajaranFactory extends Factory
{
    protected $model = JadwalPelajaran::class;

    public function definition(): array
    {
        return [
            'kelas_id' => Kelas::factory(),
            'mata_pelajaran_id' => MataPelajaran::factory(),
            'pegawai_id' => Pegawai::factory(),
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'semester' => fake()->randomElement(['ganjil', 'genap']),
            'hari' => fake()->randomElement(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']),
            'jam_ke_mulai' => fake()->numberBetween(1, 8),
            'jam_ke_selesai' => fake()->numberBetween(2, 10),
            'ruangan' => 'Ruang '.fake()->randomLetter().fake()->numberBetween(1, 20),
        ];
    }
}
