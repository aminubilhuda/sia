<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'tipe' => fake()->randomElement(['create', 'update', 'delete']),
            'aksi' => fake()->sentence(),
            'tabel' => fake()->randomElement(['siswa', 'pegawai', 'nilai', 'spp', 'gaji']),
            'target_id' => fake()->numberBetween(1, 100),
            'data_lama' => null,
            'data_baru' => null,
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }
}
