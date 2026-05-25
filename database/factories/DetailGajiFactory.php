<?php

namespace Database\Factories;

use App\Models\DetailGaji;
use App\Models\GajiPegawai;
use App\Models\KomponenGaji;
use Illuminate\Database\Eloquent\Factories\Factory;

class DetailGajiFactory extends Factory
{
    protected $model = DetailGaji::class;

    public function definition(): array
    {
        return [
            'gaji_pegawai_id' => GajiPegawai::factory(),
            'komponen_gaji_id' => KomponenGaji::factory(),
            'nominal' => fake()->numberBetween(50000, 5000000),
            'keterangan' => fake()->optional()->sentence(),
        ];
    }
}
