<?php

namespace Tests\Feature\Admin;

use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaTest extends TestCase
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
        $response = $this->get(route('admin.siswa.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.siswa.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.siswa.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.siswa.store'), [
            'nisn' => '1234567890',
            'nis' => '2025001',
            'nama_lengkap' => 'Budi Santoso',
            'nama_panggilan' => 'Budi',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-15',
            'agama' => 'Islam',
            'alamat' => 'Jl. Merdeka No. 10',
            'tanggal_masuk' => '2025-07-01',
            'status' => 'Aktif',
        ]);

        $response->assertRedirect(route('admin.siswa.index'));
        $this->assertDatabaseHas('siswa', ['nis' => '2025001']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.siswa.store'), []);

        $response->assertSessionHasErrors(['nis', 'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'tanggal_masuk', 'status']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $siswa = Siswa::create([
            'nisn' => '1234567890',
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

        $response = $this->get(route('admin.siswa.show', $siswa->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $siswa = Siswa::create([
            'nisn' => '1234567890',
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

        $response = $this->get(route('admin.siswa.edit', $siswa->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $siswa = Siswa::create([
            'nisn' => '1234567890',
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

        $response = $this->put(route('admin.siswa.update', $siswa->id), [
            'nis' => '2025001',
            'nama_lengkap' => 'Budi Santoso Update',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-15',
            'agama' => 'Islam',
            'alamat' => 'Jl. Merdeka No. 10',
            'tanggal_masuk' => '2025-07-01',
            'status' => 'Aktif',
        ]);

        $response->assertRedirect(route('admin.siswa.index'));
        $this->assertDatabaseHas('siswa', ['nama_lengkap' => 'Budi Santoso Update']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $siswa = Siswa::create([
            'nisn' => '1234567890',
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

        $response = $this->delete(route('admin.siswa.destroy', $siswa->id));

        $response->assertRedirect(route('admin.siswa.index'));
        $this->assertSoftDeleted($siswa);
    }
}
