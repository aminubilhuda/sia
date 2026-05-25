<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Mengajar;
use App\Models\Pegawai;
use App\Models\TahunPelajaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class MengajarFactory extends Factory
{
    protected $model = Mengajar::class;

    public function definition(): array
    {
        return [
            'pegawai_id' => Pegawai::factory(),
            'mata_pelajaran_id' => MataPelajaran::factory(),
            'kelas_id' => Kelas::factory(),
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'semester' => fake()->randomElement(['ganjil', 'genap']),
        ];
    }
}
