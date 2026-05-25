<?php

namespace Tests\Feature\Admin;

use App\Models\TahunPelajaran;
use App\Models\TarifSpp;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TarifSppTest extends TestCase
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
        $response = $this->get(route('admin.tarif-spp.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.tarif-spp.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.tarif-spp.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);

        $response = $this->post(route('admin.tarif-spp.store'), [
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'tingkat' => '1',
            'nama_tarif' => 'SPP Kelas 10',
            'nominal' => 200000,
        ]);

        $response->assertRedirect(route('admin.tarif-spp.index'));
        $this->assertDatabaseHas('tarif_spp', ['nama_tarif' => 'SPP Kelas 10']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.tarif-spp.store'), []);

        $response->assertSessionHasErrors(['tahun_pelajaran_id', 'tingkat', 'nama_tarif', 'nominal']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);

        $response = $this->get(route('admin.tarif-spp.show', $tarif->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);

        $response = $this->get(route('admin.tarif-spp.edit', $tarif->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);

        $response = $this->put(route('admin.tarif-spp.update', $tarif->id), [
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'tingkat' => '2',
            'nama_tarif' => 'SPP Kelas 11',
            'nominal' => 250000,
        ]);

        $response->assertRedirect(route('admin.tarif-spp.index'));
        $this->assertDatabaseHas('tarif_spp', ['nama_tarif' => 'SPP Kelas 11']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);

        $response = $this->delete(route('admin.tarif-spp.destroy', $tarif->id));

        $response->assertRedirect(route('admin.tarif-spp.index'));
        $this->assertDatabaseMissing('tarif_spp', ['id' => $tarif->id]);
    }
}
