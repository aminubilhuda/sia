<?php

namespace Database\Factories;

use App\Models\Sekolah;
use Illuminate\Database\Eloquent\Factories\Factory;

class SekolahFactory extends Factory
{
    protected $model = Sekolah::class;

    public function definition(): array
    {
        return [
            'npsn' => fake()->unique()->numerify('########'),
            'nama_sekolah' => 'SMA '.fake()->city(),
            'jenjang' => fake()->randomElement(['SD', 'SMP', 'SMA', 'SMK']),
            'alamat' => fake()->address(),
            'kota' => fake()->city(),
            'provinsi' => fake()->state(),
            'kode_pos' => fake()->postcode(),
            'telepon' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'website' => fake()->url(),
            'logo' => null,
            'kepala_sekolah' => fake()->name(),
            'nip_kepala' => fake()->numerify('################'),
            'akreditasi' => fake()->randomElement(['A', 'B', 'C']),
            'dapodik_last_sync' => null,
        ];
    }
}
