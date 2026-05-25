<?php

namespace Database\Factories;

use App\Models\GajiPegawai;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GajiPegawaiFactory extends Factory
{
    protected $model = GajiPegawai::class;

    public function definition(): array
    {
        $penghasilan = fake()->numberBetween(3000000, 8000000);
        $potongan = fake()->numberBetween(100000, 500000);

        return [
            'pegawai_id' => Pegawai::factory(),
            'periode_bulan' => fake()->numberBetween(1, 12),
            'periode_tahun' => fake()->numberBetween(2024, 2026),
            'total_penghasilan' => $penghasilan,
            'total_potongan' => $potongan,
            'gaji_bersih' => $penghasilan - $potongan,
            'status' => fake()->randomElement(['draft', 'disetujui', 'dibayar', 'dibatalkan']),
            'tanggal_bayar' => fake()->optional()->date(),
            'metode_bayar' => fake()->randomElement(['transfer', 'tunai', 'cheque']),
            'slip_path' => null,
            'dibuat_oleh' => User::factory(),
        ];
    }
}
