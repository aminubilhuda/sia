<?php

namespace Database\Factories;

use App\Models\Kurikulum;
use App\Models\TemplateRapor;
use Illuminate\Database\Eloquent\Factories\Factory;

class TemplateRaporFactory extends Factory
{
    protected $model = TemplateRapor::class;

    public function definition(): array
    {
        return [
            'kurikulum_id' => Kurikulum::factory(),
            'tipe' => fake()->randomElement(['A', 'B']),
            'nama' => 'Template '.fake()->words(2, true),
            'jenjang' => fake()->randomElement(['SD', 'SMP', 'SMA', 'SMK']),
            'template_path' => 'rapor/templates/'.fake()->slug().'.blade.php',
            'konfigurasi' => ['show_ekskul' => true, 'show_prestasi' => false],
            'is_active' => true,
        ];
    }
}
