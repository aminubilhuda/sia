<?php

namespace Tests\Feature\Admin;

use App\Models\Kurikulum;
use App\Models\MataPelajaran;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MataPelajaranTest extends TestCase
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
        $response = $this->get(route('admin.mata-pelajaran.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.mata-pelajaran.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.mata-pelajaran.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $kurikulum = Kurikulum::create([
            'nama' => 'Kurikulum Merdeka',
            'kode' => 'KUR-MERDEKA',
            'tipe_penilaian' => 'KKM',
            'tipe_rapor' => 'A',
            'komponen_nilai' => [],
            'bobot_nilai' => [],
        ]);

        $response = $this->post(route('admin.mata-pelajaran.store'), [
            'kurikulum_id' => $kurikulum->id,
            'kode' => 'MTK-10',
            'nama' => 'Matematika',
            'kelompok' => 'A',
            'tingkat' => '10',
        ]);

        $response->assertRedirect(route('admin.mata-pelajaran.index'));
        $this->assertDatabaseHas('mata_pelajaran', ['kode' => 'MTK-10']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.mata-pelajaran.store'), []);

        $response->assertSessionHasErrors(['kurikulum_id', 'kode', 'nama', 'kelompok', 'tingkat']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);

        $response = $this->get(route('admin.mata-pelajaran.show', $mataPelajaran->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);

        $response = $this->get(route('admin.mata-pelajaran.edit', $mataPelajaran->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);

        $response = $this->put(route('admin.mata-pelajaran.update', $mataPelajaran->id), [
            'kurikulum_id' => $kurikulum->id,
            'kode' => 'MTK-11',
            'nama' => 'Matematika Lanjutan',
            'kelompok' => 'A',
            'tingkat' => '11',
        ]);

        $response->assertRedirect(route('admin.mata-pelajaran.index'));
        $this->assertDatabaseHas('mata_pelajaran', ['kode' => 'MTK-11']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);

        $response = $this->delete(route('admin.mata-pelajaran.destroy', $mataPelajaran->id));

        $response->assertRedirect(route('admin.mata-pelajaran.index'));
        $this->assertDatabaseMissing('mata_pelajaran', ['id' => $mataPelajaran->id]);
    }
}
