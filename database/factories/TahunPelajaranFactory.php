<?php

namespace Database\Factories;

use App\Models\TahunPelajaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class TahunPelajaranFactory extends Factory
{
    protected $model = TahunPelajaran::class;

    public function definition(): array
    {
        $year = fake()->numberBetween(2020, 2030);

        return [
            'nama' => $year.'/'.($year + 1),
            'tanggal_mulai' => now()->startOfYear(),
            'tanggal_selesai' => now()->endOfYear(),
            'is_aktif' => false,
            'semester_aktif' => fake()->randomElement(['ganjil', 'genap']),
        ];
    }
}
