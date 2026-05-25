<?php

namespace Database\Factories;

use App\Models\PembayaranSpp;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PembayaranSppFactory extends Factory
{
    protected $model = PembayaranSpp::class;

    public function definition(): array
    {
        return [
            'tagihan_spp_id' => TagihanSpp::factory(),
            'siswa_id' => Siswa::factory(),
            'nomor_kwitansi' => fake()->unique()->numerify('KW-SPP-########'),
            'tanggal_bayar' => fake()->date(),
            'nominal_bayar' => fake()->numberBetween(100000, 300000),
            'metode_bayar' => fake()->randomElement(['tunai', 'transfer', 'edc']),
            'bukti_bayar' => null,
            'catatan' => fake()->optional()->sentence(),
            'diterima_oleh' => User::factory(),
        ];
    }
}
