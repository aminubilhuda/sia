<?php

namespace Database\Factories;

use App\Models\Siswa;
use App\Models\TagihanSpp;
use App\Models\TahunPelajaran;
use App\Models\TarifSpp;
use Illuminate\Database\Eloquent\Factories\Factory;

class TagihanSppFactory extends Factory
{
    protected $model = TagihanSpp::class;

    public function definition(): array
    {
        $nominal = fake()->numberBetween(100000, 300000);

        return [
            'siswa_id' => Siswa::factory(),
            'tahun_pelajaran_id' => TahunPelajaran::factory(),
            'bulan' => fake()->numberBetween(1, 12),
            'tahun' => fake()->numberBetween(2024, 2026),
            'tarif_spp_id' => TarifSpp::factory(),
            'nominal_tagihan' => $nominal,
            'diskon' => 0,
            'denda' => 0,
            'nominal_akhir' => $nominal,
            'status' => fake()->randomElement(['belum_dibayar', 'lunas', 'tertunggak', 'dibebaskan']),
            'tanggal_jatuh_tempo' => fake()->date(),
        ];
    }
}
