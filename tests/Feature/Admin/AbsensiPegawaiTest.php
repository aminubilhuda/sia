<?php

namespace Tests\Feature\Admin;

use App\Models\AbsensiPegawai;
use App\Models\Pegawai;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AbsensiPegawaiTest extends TestCase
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
        $response = $this->get(route('admin.absensi-pegawai.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.absensi-pegawai.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.absensi-pegawai.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);

        $response = $this->post(route('admin.absensi-pegawai.store'), [
            'pegawai_id' => $pegawai->id,
            'tanggal' => '2025-07-15',
            'jam_masuk' => '07:00',
            'jam_keluar' => '16:00',
            'status' => 'Hadir',
        ]);

        $response->assertRedirect(route('admin.absensi-pegawai.index'));
        $this->assertDatabaseHas('absensi_pegawai', ['pegawai_id' => $pegawai->id]);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.absensi-pegawai.store'), []);

        $response->assertSessionHasErrors(['pegawai_id', 'tanggal', 'status']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $absensi = AbsensiPegawai::create(['pegawai_id' => $pegawai->id, 'tanggal' => '2025-07-15', 'jam_masuk' => '07:00', 'jam_keluar' => '16:00', 'status' => 'Hadir', 'sumber' => 'manual', 'dicatat_oleh' => $authUser->id]);

        $response = $this->get(route('admin.absensi-pegawai.show', $absensi->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $absensi = AbsensiPegawai::create(['pegawai_id' => $pegawai->id, 'tanggal' => '2025-07-15', 'jam_masuk' => '07:00', 'jam_keluar' => '16:00', 'status' => 'Hadir', 'sumber' => 'manual', 'dicatat_oleh' => $authUser->id]);

        $response = $this->get(route('admin.absensi-pegawai.edit', $absensi->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $absensi = AbsensiPegawai::create(['pegawai_id' => $pegawai->id, 'tanggal' => '2025-07-15', 'jam_masuk' => '07:00', 'jam_keluar' => '16:00', 'status' => 'Hadir', 'sumber' => 'manual', 'dicatat_oleh' => $authUser->id]);

        $response = $this->put(route('admin.absensi-pegawai.update', $absensi->id), [
            'pegawai_id' => $pegawai->id,
            'tanggal' => '2025-07-16',
            'status' => 'Izin',
        ]);

        $response->assertRedirect(route('admin.absensi-pegawai.index'));
        $this->assertDatabaseHas('absensi_pegawai', ['status' => 'Izin']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $absensi = AbsensiPegawai::create(['pegawai_id' => $pegawai->id, 'tanggal' => '2025-07-15', 'jam_masuk' => '07:00', 'jam_keluar' => '16:00', 'status' => 'Hadir', 'sumber' => 'manual', 'dicatat_oleh' => $authUser->id]);

        $response = $this->delete(route('admin.absensi-pegawai.destroy', $absensi->id));

        $response->assertRedirect(route('admin.absensi-pegawai.index'));
        $this->assertDatabaseMissing('absensi_pegawai', ['id' => $absensi->id]);
    }
}
