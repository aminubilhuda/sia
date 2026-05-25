<?php

namespace Database\Factories;

use App\Models\TahunPelajaran;
use App\Models\TarifSpp;
use Illuminate\Database\Eloquent\Factories\Factory;

class TarifSppFactory extends Factory
{
    protected $model = TarifSpp::class;

    public function definition(): array
    {
        return [
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'tingkat' => fake()->randomElement(['10', '11', '12']),
            'nama_tarif' => fake()->randomElement(['SPP Reguler', 'SPP Subsidi', 'SPP Khusus']),
            'nominal' => fake()->numberBetween(100000, 500000),
            'keterangan' => fake()->optional()->sentence(),
        ];
    }
}
