<?php

namespace Tests\Feature\Admin;

use App\Models\TahunPelajaran;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahunPelajaranTest extends TestCase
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
        $response = $this->get(route('admin.tahun-pelajaran.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.tahun-pelajaran.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.tahun-pelajaran.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.tahun-pelajaran.store'), [
            'nama' => '2025/2026',
            'tanggal_mulai' => '2025-07-01',
            'tanggal_selesai' => '2026-06-30',
            'semester_aktif' => '1',
            'is_aktif' => true,
        ]);

        $response->assertRedirect(route('admin.tahun-pelajaran.index'));
        $this->assertDatabaseHas('tahun_pelajaran', ['nama' => '2025/2026']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.tahun-pelajaran.store'), []);

        $response->assertSessionHasErrors(['nama', 'tanggal_mulai', 'tanggal_selesai', 'semester_aktif']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create([
            'nama' => '2025/2026',
            'tanggal_mulai' => '2025-07-01',
            'tanggal_selesai' => '2026-06-30',
            'semester_aktif' => '1',
        ]);

        $response = $this->get(route('admin.tahun-pelajaran.show', $tahunPelajaran->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create([
            'nama' => '2025/2026',
            'tanggal_mulai' => '2025-07-01',
            'tanggal_selesai' => '2026-06-30',
            'semester_aktif' => '1',
        ]);

        $response = $this->get(route('admin.tahun-pelajaran.edit', $tahunPelajaran->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create([
            'nama' => '2025/2026',
            'tanggal_mulai' => '2025-07-01',
            'tanggal_selesai' => '2026-06-30',
            'semester_aktif' => '1',
        ]);

        $response = $this->put(route('admin.tahun-pelajaran.update', $tahunPelajaran->id), [
            'nama' => '2026/2027',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2027-06-30',
            'semester_aktif' => '2',
        ]);

        $response->assertRedirect(route('admin.tahun-pelajaran.index'));
        $this->assertDatabaseHas('tahun_pelajaran', ['nama' => '2026/2027']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create([
            'nama' => '2025/2026',
            'tanggal_mulai' => '2025-07-01',
            'tanggal_selesai' => '2026-06-30',
            'semester_aktif' => '1',
        ]);

        $response = $this->delete(route('admin.tahun-pelajaran.destroy', $tahunPelajaran->id));

        $response->assertRedirect(route('admin.tahun-pelajaran.index'));
        $this->assertDatabaseMissing('tahun_pelajaran', ['id' => $tahunPelajaran->id]);
    }
}
