<?php

namespace Tests\Feature\Admin;

use App\Models\GajiPegawai;
use App\Models\Pegawai;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GajiPegawaiTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate(): void
    {
        $user = User::factory()->create();

        $this->seed(RolePermissionSeeder::class);

        $user->assignRole('super_admin');

        $this->actingAs($user);
    }

    public function test_index_requires_auth(): void
    {
        $response = $this->get(route('admin.gaji-pegawai.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.gaji-pegawai.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.gaji-pegawai.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);

        $response = $this->post(route('admin.gaji-pegawai.store'), [
            'pegawai_id' => $pegawai->id,
            'periode_bulan' => 7,
            'periode_tahun' => 2025,
            'total_penghasilan' => 5000000,
            'total_potongan' => 500000,
            'status' => 'Dibayar',
            'tanggal_bayar' => '2025-07-25',
        ]);

        $response->assertRedirect(route('admin.gaji-pegawai.index'));
        $this->assertDatabaseHas('gaji_pegawai', ['pegawai_id' => $pegawai->id]);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.gaji-pegawai.store'), []);

        $response->assertSessionHasErrors(['pegawai_id', 'periode_bulan', 'periode_tahun', 'total_penghasilan', 'total_potongan', 'status']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $gaji = GajiPegawai::create(['pegawai_id' => $pegawai->id, 'periode_bulan' => 7, 'periode_tahun' => 2025, 'total_penghasilan' => 5000000, 'total_potongan' => 500000, 'gaji_bersih' => 4500000, 'status' => 'Dibayar', 'dibuat_oleh' => $authUser->id]);

        $response = $this->get(route('admin.gaji-pegawai.show', $gaji->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $gaji = GajiPegawai::create(['pegawai_id' => $pegawai->id, 'periode_bulan' => 7, 'periode_tahun' => 2025, 'total_penghasilan' => 5000000, 'total_potongan' => 500000, 'gaji_bersih' => 4500000, 'status' => 'Dibayar', 'dibuat_oleh' => $authUser->id]);

        $response = $this->get(route('admin.gaji-pegawai.edit', $gaji->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $gaji = GajiPegawai::create(['pegawai_id' => $pegawai->id, 'periode_bulan' => 7, 'periode_tahun' => 2025, 'total_penghasilan' => 5000000, 'total_potongan' => 500000, 'gaji_bersih' => 4500000, 'status' => 'Dibayar', 'dibuat_oleh' => $authUser->id]);

        $response = $this->put(route('admin.gaji-pegawai.update', $gaji->id), [
            'pegawai_id' => $pegawai->id,
            'periode_bulan' => 8,
            'periode_tahun' => 2025,
            'total_penghasilan' => 5500000,
            'total_potongan' => 500000,
            'status' => 'Dibayar',
        ]);

        $response->assertRedirect(route('admin.gaji-pegawai.index'));
        $this->assertDatabaseHas('gaji_pegawai', ['total_penghasilan' => 5500000]);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $gaji = GajiPegawai::create(['pegawai_id' => $pegawai->id, 'periode_bulan' => 7, 'periode_tahun' => 2025, 'total_penghasilan' => 5000000, 'total_potongan' => 500000, 'gaji_bersih' => 4500000, 'status' => 'Dibayar', 'dibuat_oleh' => $authUser->id]);

        $response = $this->delete(route('admin.gaji-pegawai.destroy', $gaji->id));

        $response->assertRedirect(route('admin.gaji-pegawai.index'));
        $this->assertDatabaseMissing('gaji_pegawai', ['id' => $gaji->id]);
    }
}
