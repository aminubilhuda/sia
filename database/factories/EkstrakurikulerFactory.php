<?php

namespace Database\Factories;

use App\Models\Ekstrakurikuler;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

class EkstrakurikulerFactory extends Factory
{
    protected $model = Ekstrakurikuler::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->randomElement(['Pramuka', 'Paskibra', 'PMR', 'Rohis', 'Basket', 'Voli', 'Futsal', 'Seni Tari', 'Paduan Suara', 'Teater']),
            'pembina_id' => Pegawai::factory(),
            'deskripsi' => fake()->sentence(),
            'hari' => fake()->randomElement(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']),
            'jam_mulai' => fake()->time(),
            'jam_selesai' => fake()->time(),
            'tempat' => fake()->randomElement(['Lapangan', 'Aula', 'Ruang Kelas', 'Lab Bahasa']),
            'kuota' => fake()->numberBetween(20, 40),
            'is_active' => true,
        ];
    }
}
