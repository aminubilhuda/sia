<?php

namespace Tests\Feature\Admin;

use App\Models\Ekstrakurikuler;
use App\Models\Pegawai;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EkstrakurikulerTest extends TestCase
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
        $response = $this->get(route('admin.ekstrakurikuler.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.ekstrakurikuler.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.ekstrakurikuler.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $pegawai = Pegawai::create([
            'nip' => '198001012025011001',
            'nama_lengkap' => 'Dr. John Doe',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1980-01-01',
            'agama' => 'Islam',
            'alamat' => 'Jl. Pegawai No. 1',
            'jenis_pegawai' => 'Guru',
            'status_kepegawaian' => 'PNS',
            'pendidikan_terakhir' => 'S2',
            'tanggal_bergabung' => '2020-01-01',
            'status' => 'Aktif',
        ]);

        $response = $this->post(route('admin.ekstrakurikuler.store'), [
            'nama' => 'Pramuka',
            'pembina_id' => $pegawai->id,
            'deskripsi' => 'Kegiatan Pramuka',
            'hari' => 'Sabtu',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:00',
            'tempat' => 'Lapangan',
            'kuota' => 40,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.ekstrakurikuler.index'));
        $this->assertDatabaseHas('ekstrakurikuler', ['nama' => 'Pramuka']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.ekstrakurikuler.store'), []);

        $response->assertSessionHasErrors(['nama', 'pembina_id']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $ekskul = Ekstrakurikuler::create(['nama' => 'Pramuka', 'pembina_id' => $pegawai->id]);

        $response = $this->get(route('admin.ekstrakurikuler.show', $ekskul->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $ekskul = Ekstrakurikuler::create(['nama' => 'Pramuka', 'pembina_id' => $pegawai->id]);

        $response = $this->get(route('admin.ekstrakurikuler.edit', $ekskul->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $ekskul = Ekstrakurikuler::create(['nama' => 'Pramuka', 'pembina_id' => $pegawai->id]);

        $response = $this->put(route('admin.ekstrakurikuler.update', $ekskul->id), [
            'nama' => 'Paskibra',
            'pembina_id' => $pegawai->id,
        ]);

        $response->assertRedirect(route('admin.ekstrakurikuler.index'));
        $this->assertDatabaseHas('ekstrakurikuler', ['nama' => 'Paskibra']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $ekskul = Ekstrakurikuler::create(['nama' => 'Pramuka', 'pembina_id' => $pegawai->id]);

        $response = $this->delete(route('admin.ekstrakurikuler.destroy', $ekskul->id));

        $response->assertRedirect(route('admin.ekstrakurikuler.index'));
        $this->assertDatabaseMissing('ekstrakurikuler', ['id' => $ekskul->id]);
    }
}
