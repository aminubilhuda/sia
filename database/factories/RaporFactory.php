<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Rapor;
use App\Models\Siswa;
use App\Models\TahunPelajaran;
use App\Models\TemplateRapor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RaporFactory extends Factory
{
    protected $model = Rapor::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'kelas_id' => Kelas::factory(),
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'semester' => fake()->randomElement(['1', '2']),
            'template_rapor_id' => TemplateRapor::factory(),
            'total_kehadiran_hadir' => fake()->numberBetween(80, 120),
            'total_kehadiran_sakit' => fake()->numberBetween(0, 5),
            'total_kehadiran_izin' => fake()->numberBetween(0, 3),
            'total_kehadiran_alpa' => fake()->numberBetween(0, 2),
            'total_hari_efektif' => 120,
            'catatan_wali_kelas' => fake()->optional()->sentence(),
            'prestasi' => fake()->optional()->sentence(),
            'ekstra_kurikuler' => null,
            'status' => fake()->randomElement(['Draft', 'Final', 'Terbit']),
            'diterbitkan_oleh' => User::factory(),
            'diterbitkan_at' => fake()->optional()->dateTime(),
            'file_path' => null,
        ];
    }
}
