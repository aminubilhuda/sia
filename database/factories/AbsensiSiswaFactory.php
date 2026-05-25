<?php

namespace Database\Factories;

use App\Models\AbsensiSiswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\TahunPelajaran;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AbsensiSiswaFactory extends Factory
{
    protected $model = AbsensiSiswa::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'kelas_id' => Kelas::factory(),
            'mata_pelajaran_id' => fake()->optional(0.7)->passthrough(MataPelajaran::factory()),
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'tanggal' => fake()->date(),
            'jam_ke' => fake()->numberBetween(1, 10),
            'status' => fake()->randomElement(['hadir', 'sakit', 'izin', 'alpa', 'terlambat']),
            'keterangan' => fake()->optional()->sentence(),
            'surat_keterangan' => null,
            'dicatat_oleh' => User::factory(),
        ];
    }
}
