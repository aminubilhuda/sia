<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        return [
            'key' => fake()->unique()->word(),
            'value' => fake()->sentence(),
            'grup' => fake()->randomElement(['umum', 'sekolah', 'akademik', 'keuangan']),
            'keterangan' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }
}
