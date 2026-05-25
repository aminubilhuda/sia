<?php

namespace Database\Factories;

use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

class PegawaiFactory extends Factory
{
    protected $model = Pegawai::class;

    public function definition(): array
    {
        return [
            'nip' => fake()->unique()->numerify('################'),
            'nuptk' => fake()->unique()->numerify('################'),
            'nik' => fake()->unique()->numerify('################'),
            'nama_lengkap' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->date(),
            'agama' => fake()->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']),
            'alamat' => fake()->address(),
            'telepon' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'foto' => null,
            'jenis_pegawai' => fake()->randomElement(['guru', 'tendik']),
            'status_kepegawaian' => fake()->randomElement(['pns', 'pppk', 'honorer', 'tetap', 'kontrak']),
            'golongan' => fake()->randomElement(['III/a', 'III/b', 'III/c', 'III/d', 'IV/a', 'IV/b']),
            'jabatan' => fake()->jobTitle(),
            'pendidikan_terakhir' => fake()->randomElement(['SMA', 'D3', 'S1', 'S2', 'S3']),
            'jurusan_pendidikan' => fake()->randomElement(['Pendidikan Matematika', 'Pendidikan Bahasa', 'Pendidikan IPA', 'Manajemen', 'Teknik Informatika']),
            'tanggal_bergabung' => fake()->date(),
            'status' => 'aktif',
            'nomor_rekening' => fake()->bankAccountNumber(),
            'nama_bank' => fake()->randomElement(['BNI', 'BRI', 'Mandiri', 'BTN', 'BCA']),
            'npwp' => fake()->unique()->numerify('##.###.###.#-###.###'),
            'dapodik_id' => null,
            'user_id' => null,
        ];
    }
}
