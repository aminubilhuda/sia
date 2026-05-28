<?php

namespace Database\Factories;

use App\Models\Jurusan;
use Illuminate\Database\Eloquent\Factories\Factory;

class JurusanFactory extends Factory
{
    protected $model = Jurusan::class;

    public function definition(): array
    {
        return [
            'kode' => fake()->unique()->lexify('JR-???'),
            'nama' => fake()->randomElement(['IPA', 'IPS', 'Bahasa', 'Multimedia', 'Perhotelan']),
            'is_active' => true,
        ];
    }
}
