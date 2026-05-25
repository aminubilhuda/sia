<?php

namespace Database\Factories;

use App\Models\KomponenGaji;
use Illuminate\Database\Eloquent\Factories\Factory;

class KomponenGajiFactory extends Factory
{
    protected $model = KomponenGaji::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->randomElement(['Gaji Pokok', 'Tunjangan Jabatan', 'Tunjangan Fungsional', 'Tunjangan Keluarga', 'Tunjangan Makan', 'Tunjangan Transport', 'Potongan PPH', 'Potongan BPJS', 'Potongan Absensi']),
            'tipe' => fake()->randomElement(['penghasilan', 'potongan']),
            'kategori' => fake()->randomElement(['tetap', 'variabel']),
            'formula' => null,
            'is_active' => true,
        ];
    }
}
