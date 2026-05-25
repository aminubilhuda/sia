<?php

namespace Database\Factories;

use App\Models\AbsensiPegawai;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

class AbsensiPegawaiFactory extends Factory
{
    protected $model = AbsensiPegawai::class;

    public function definition(): array
    {
        return [
            'pegawai_id' => Pegawai::factory(),
            'tanggal' => fake()->date(),
            'jam_masuk' => fake()->optional()->dateTime(),
            'jam_keluar' => fake()->optional()->dateTime(),
            'status' => fake()->randomElement(['hadir', 'sakit', 'izin', 'cuti', 'tanpa_keterangan']),
            'keterlambatan_menit' => fake()->optional(0.3)->numberBetween(5, 120),
            'keterangan' => fake()->optional()->sentence(),
            'sumber' => fake()->randomElement(['manual', 'mesin', 'aplikasi']),
            'dicatat_oleh' => null,
        ];
    }
}
