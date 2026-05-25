<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\RekapNilai;
use App\Models\Siswa;
use App\Models\TahunPelajaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class RekapNilaiFactory extends Factory
{
    protected $model = RekapNilai::class;

    public function definition(): array
    {
        $pengetahuan = fake()->numberBetween(60, 100);
        $keterampilan = fake()->numberBetween(60, 100);
        $akhir = round(($pengetahuan + $keterampilan) / 2);

        return [
            'siswa_id' => Siswa::factory(),
            'mata_pelajaran_id' => MataPelajaran::factory(),
            'kelas_id' => Kelas::factory(),
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'semester' => fake()->randomElement(['ganjil', 'genap']),
            'nilai_pengetahuan' => $pengetahuan,
            'nilai_keterampilan' => $keterampilan,
            'nilai_sikap_spiritual' => fake()->randomElement(['A', 'B', 'C', 'D']),
            'nilai_sikap_sosial' => fake()->randomElement(['A', 'B', 'C', 'D']),
            'nilai_akhir' => $akhir,
            'predikat' => $akhir >= 90 ? 'A' : ($akhir >= 80 ? 'B' : ($akhir >= 70 ? 'C' : 'D')),
            'deskripsi' => fake()->sentence(),
            'tuntas' => $akhir >= 70,
        ];
    }
}
