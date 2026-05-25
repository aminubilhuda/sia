<?php

namespace Database\Factories;

use App\Models\KoreksiPembayaran;
use App\Models\PembayaranSpp;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class KoreksiPembayaranFactory extends Factory
{
    protected $model = KoreksiPembayaran::class;

    public function definition(): array
    {
        $sebelum = fake()->numberBetween(100000, 300000);

        return [
            'pembayaran_spp_id' => PembayaranSpp::factory(),
            'nominal_sebelum' => $sebelum,
            'nominal_sesudah' => fake()->numberBetween(50000, $sebelum),
            'alasan' => fake()->sentence(),
            'dibuat_oleh' => User::factory(),
        ];
    }
}
