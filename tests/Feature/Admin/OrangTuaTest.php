<?php

namespace Tests\Feature\Admin;

use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrangTuaTest extends TestCase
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
        $response = $this->get(route('admin.orang-tua.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.orang-tua.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.orang-tua.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $siswa = Siswa::create([
            'nis' => '2025001',
            'nama_lengkap' => 'Budi Santoso',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-15',
            'agama' => 'Islam',
            'alamat' => 'Jl. Merdeka No. 10',
            'tanggal_masuk' => '2025-07-01',
            'status' => 'Aktif',
        ]);

        $response = $this->post(route('admin.orang-tua.store'), [
            'siswa_id' => $siswa->id,
            'hubungan' => 'Ayah',
            'nama_lengkap' => 'Supriyanto',
            'nik' => '3173010101900001',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1980-01-01',
            'pendidikan' => 'S1',
            'pekerjaan' => 'PNS',
            'telepon' => '08123456789',
            'is_wali_utama' => true,
        ]);

        $response->assertRedirect(route('admin.orang-tua.index'));
        $this->assertDatabaseHas('orang_tua', ['nik' => '3173010101900001']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.orang-tua.store'), []);

        $response->assertSessionHasErrors(['siswa_id', 'hubungan', 'nama_lengkap']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $orangTua = OrangTua::create(['siswa_id' => $siswa->id, 'hubungan' => 'Ayah', 'nama_lengkap' => 'Supriyanto']);

        $response = $this->get(route('admin.orang-tua.show', $orangTua->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $orangTua = OrangTua::create(['siswa_id' => $siswa->id, 'hubungan' => 'Ayah', 'nama_lengkap' => 'Supriyanto']);

        $response = $this->get(route('admin.orang-tua.edit', $orangTua->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $orangTua = OrangTua::create(['siswa_id' => $siswa->id, 'hubungan' => 'Ayah', 'nama_lengkap' => 'Supriyanto']);

        $response = $this->put(route('admin.orang-tua.update', $orangTua->id), [
            'siswa_id' => $siswa->id,
            'hubungan' => 'Ibu',
            'nama_lengkap' => 'Supriyanti',
        ]);

        $response->assertRedirect(route('admin.orang-tua.index'));
        $this->assertDatabaseHas('orang_tua', ['nama_lengkap' => 'Supriyanti']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $orangTua = OrangTua::create(['siswa_id' => $siswa->id, 'hubungan' => 'Ayah', 'nama_lengkap' => 'Supriyanto']);

        $response = $this->delete(route('admin.orang-tua.destroy', $orangTua->id));

        $response->assertRedirect(route('admin.orang-tua.index'));
        $this->assertDatabaseMissing('orang_tua', ['id' => $orangTua->id]);
    }
}
