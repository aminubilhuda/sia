<?php

namespace Database\Factories;

use App\Models\OrangTua;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrangTuaFactory extends Factory
{
    protected $model = OrangTua::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'hubungan' => fake()->randomElement(['Ayah', 'Ibu', 'Wali']),
            'nama_lengkap' => fake()->name(),
            'nik' => fake()->unique()->numerify('################'),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->date(),
            'pendidikan' => fake()->randomElement(['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3']),
            'pekerjaan' => fake()->randomElement(['PNS', 'Swasta', 'Wiraswasta', 'Petani', 'Nelayan', 'Guru', 'Dokter']),
            'penghasilan' => fake()->randomElement(['< 1 Juta', '1-3 Juta', '3-5 Juta', '5-10 Juta', '> 10 Juta']),
            'telepon' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'alamat' => fake()->address(),
            'is_wali_utama' => true,
            'user_id' => null,
        ];
    }
}
