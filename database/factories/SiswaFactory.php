<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    public function definition(): array
    {
        return [
            'nisn' => fake()->unique()->numerify('##########'),
            'nis' => fake()->unique()->numerify('#########'),
            'nama_lengkap' => fake()->name(),
            'nama_panggilan' => fake()->firstName(),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->date(),
            'agama' => fake()->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']),
            'alamat' => fake()->address(),
            'rt_rw' => fake()->numerify('###/###'),
            'kelurahan' => fake()->streetName(),
            'kecamatan' => fake()->streetName(),
            'kota' => fake()->city(),
            'provinsi' => fake()->state(),
            'kode_pos' => fake()->postcode(),
            'telepon' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'foto' => null,
            'anak_ke' => fake()->numberBetween(1, 5),
            'jumlah_saudara' => fake()->numberBetween(0, 6),
            'tinggi_badan' => fake()->numberBetween(140, 180),
            'berat_badan' => fake()->numberBetween(35, 80),
            'golongan_darah' => fake()->randomElement(['A', 'B', 'AB', 'O']),
            'kebutuhan_khusus' => null,
            'asal_sekolah' => fake()->company(),
            'tanggal_masuk' => fake()->date(),
            'status' => 'aktif',
            'dapodik_id' => null,
            'user_id' => null,
        ];
    }
}
