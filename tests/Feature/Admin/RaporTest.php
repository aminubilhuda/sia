<?php

namespace Tests\Feature\Admin;

use App\Models\Kelas;
use App\Models\Kurikulum;
use App\Models\Rapor;
use App\Models\Siswa;
use App\Models\TahunPelajaran;
use App\Models\TemplateRapor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RaporTest extends TestCase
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
        $response = $this->get(route('admin.rapor.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.rapor.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.rapor.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $siswa = Siswa::factory()->create();
        $kelas = Kelas::factory()->create();
        $tp = TahunPelajaran::factory()->create();
        $kurikulum = Kurikulum::factory()->create();
        $template = TemplateRapor::factory()->create(['kurikulum_id' => $kurikulum->id]);

        $response = $this->post(route('admin.rapor.store'), [
            'siswa_id' => $siswa->id,
            'kelas_id' => $kelas->id,
            'tahun_pelajaran_id' => $tp->id,
            'semester' => '1',
            'template_rapor_id' => $template->id,
            'status' => 'Draft',
        ]);

        $response->assertRedirect(route('admin.rapor.index'));
        $this->assertDatabaseHas('rapor', ['siswa_id' => $siswa->id]);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.rapor.store'), []);

        $response->assertSessionHasErrors(['siswa_id', 'kelas_id', 'tahun_pelajaran_id', 'semester', 'template_rapor_id']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $rapor = Rapor::factory()->create();

        $response = $this->get(route('admin.rapor.show', $rapor));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $rapor = Rapor::factory()->create();

        $response = $this->get(route('admin.rapor.edit', $rapor));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $rapor = Rapor::factory()->create(['status' => 'Draft']);

        $response = $this->put(route('admin.rapor.update', $rapor), [
            'siswa_id' => $rapor->siswa_id,
            'kelas_id' => $rapor->kelas_id,
            'tahun_pelajaran_id' => $rapor->tahun_pelajaran_id,
            'semester' => $rapor->semester,
            'template_rapor_id' => $rapor->template_rapor_id,
            'status' => 'Final',
        ]);

        $response->assertRedirect(route('admin.rapor.index'));
        $this->assertDatabaseHas('rapor', ['id' => $rapor->id, 'status' => 'Final']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $rapor = Rapor::factory()->create();

        $response = $this->delete(route('admin.rapor.destroy', $rapor));

        $response->assertRedirect(route('admin.rapor.index'));
        $this->assertDatabaseMissing('rapor', ['id' => $rapor->id]);
    }

    public function test_preview_loads(): void
    {
        $this->authenticate();

        $rapor = Rapor::factory()->create();

        $response = $this->get(route('admin.rapor.preview', $rapor));

        $response->assertStatus(200);
    }
}
