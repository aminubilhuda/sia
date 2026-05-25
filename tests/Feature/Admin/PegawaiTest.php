<?php

namespace Tests\Feature\Admin;

use App\Models\Pegawai;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PegawaiTest extends TestCase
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
        $response = $this->get(route('admin.pegawai.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.pegawai.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.pegawai.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.pegawai.store'), [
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

        $response->assertRedirect(route('admin.pegawai.index'));
        $this->assertDatabaseHas('pegawai', ['nip' => '198001012025011001']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.pegawai.store'), []);

        $response->assertSessionHasErrors(['nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'jenis_pegawai', 'status_kepegawaian', 'pendidikan_terakhir', 'tanggal_bergabung', 'status']);
    }

    public function test_show_loads(): void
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

        $response = $this->get(route('admin.pegawai.show', $pegawai->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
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

        $response = $this->get(route('admin.pegawai.edit', $pegawai->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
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

        $response = $this->put(route('admin.pegawai.update', $pegawai->id), [
            'nip' => '198001012025011001',
            'nama_lengkap' => 'Dr. Jane Doe Updated',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1980-01-01',
            'agama' => 'Islam',
            'alamat' => 'Jl. Pegawai No. 1',
            'jenis_pegawai' => 'Guru',
            'status_kepegawaian' => 'PNS',
            'pendidikan_terakhir' => 'S3',
            'tanggal_bergabung' => '2020-01-01',
            'status' => 'Aktif',
        ]);

        $response->assertRedirect(route('admin.pegawai.index'));
        $this->assertDatabaseHas('pegawai', ['nama_lengkap' => 'Dr. Jane Doe Updated']);
    }

    public function test_destroy_deletes_record(): void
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

        $response = $this->delete(route('admin.pegawai.destroy', $pegawai->id));

        $response->assertRedirect(route('admin.pegawai.index'));
        $this->assertSoftDeleted($pegawai);
    }
}
