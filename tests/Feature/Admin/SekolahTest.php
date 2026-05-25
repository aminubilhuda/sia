<?php

namespace Tests\Feature\Admin;

use App\Models\Sekolah;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SekolahTest extends TestCase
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
        $response = $this->get(route('admin.sekolah.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        Sekolah::create([
            'npsn' => '12345678',
            'nama_sekolah' => 'SMA Negeri 1 Test',
            'jenjang' => 'SMA',
            'alamat' => 'Jl. Test',
            'kota' => 'Jakarta',
            'provinsi' => 'DKI Jakarta',
        ]);

        $response = $this->get(route('admin.sekolah.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.sekolah.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.sekolah.store'), [
            'npsn' => '12345678',
            'nama_sekolah' => 'SMA Negeri 1 Test',
            'jenjang' => 'SMA',
            'alamat' => 'Jl. Merdeka No. 1',
            'telepon' => '021-123456',
            'email' => 'sma1@sch.id',
            'kepala_sekolah' => 'Dr. John Doe',
            'kota' => 'Jakarta',
            'provinsi' => 'DKI Jakarta',
        ]);

        $response->assertRedirect(route('admin.sekolah.index'));
        $this->assertDatabaseHas('sekolah', ['npsn' => '12345678']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.sekolah.store'), []);

        $response->assertSessionHasErrors(['nama_sekolah', 'jenjang']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $sekolah = Sekolah::create([
            'npsn' => '12345678',
            'nama_sekolah' => 'SMA Negeri 1 Test',
            'jenjang' => 'SMA',
            'alamat' => 'Jl. Test',
            'kota' => 'Jakarta',
            'provinsi' => 'DKI Jakarta',
        ]);

        $response = $this->get(route('admin.sekolah.show', $sekolah->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $sekolah = Sekolah::create([
            'npsn' => '12345678',
            'nama_sekolah' => 'SMA Negeri 1 Test',
            'jenjang' => 'SMA',
            'alamat' => 'Jl. Test',
            'kota' => 'Jakarta',
            'provinsi' => 'DKI Jakarta',
        ]);

        $response = $this->get(route('admin.sekolah.edit', $sekolah->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $sekolah = Sekolah::create([
            'npsn' => '12345678',
            'nama_sekolah' => 'SMA Negeri 1 Test',
            'jenjang' => 'SMA',
            'alamat' => 'Jl. Test',
            'kota' => 'Jakarta',
            'provinsi' => 'DKI Jakarta',
        ]);

        $response = $this->put(route('admin.sekolah.update', $sekolah->id), [
            'nama_sekolah' => 'SMA Negeri 2 Updated',
            'jenjang' => 'SMA',
            'kota' => 'Jakarta',
            'provinsi' => 'DKI Jakarta',
        ]);

        $response->assertRedirect(route('admin.sekolah.index'));
        $this->assertDatabaseHas('sekolah', ['nama_sekolah' => 'SMA Negeri 2 Updated']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $sekolah = Sekolah::create([
            'npsn' => '12345678',
            'nama_sekolah' => 'SMA Negeri 1 Test',
            'jenjang' => 'SMA',
            'alamat' => 'Jl. Test',
            'kota' => 'Jakarta',
            'provinsi' => 'DKI Jakarta',
        ]);

        $response = $this->delete(route('admin.sekolah.destroy', $sekolah->id));

        $response->assertRedirect(route('admin.sekolah.index'));
        $this->assertDatabaseMissing('sekolah', ['id' => $sekolah->id]);
    }
}
