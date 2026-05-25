<?php

namespace Tests\Feature\Admin;

use App\Models\Kurikulum;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KurikulumTest extends TestCase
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
        $response = $this->get(route('admin.kurikulum.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.kurikulum.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.kurikulum.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.kurikulum.store'), [
            'nama' => 'Kurikulum Merdeka',
            'kode' => 'KUR-MERDEKA',
            'deskripsi' => 'Kurikulum Merdeka Belajar',
            'tipe_penilaian' => 'harian',
            'tipe_rapor' => 'deskriptif',
            'komponen_nilai' => [],
            'bobot_nilai' => [],
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.kurikulum.index'));
        $this->assertDatabaseHas('kurikulum', ['kode' => 'KUR-MERDEKA']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.kurikulum.store'), []);

        $response->assertSessionHasErrors(['nama', 'kode']);
    }

    public function test_show_loads(): void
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

        $response = $this->get(route('admin.kurikulum.show', $kurikulum->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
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

        $response = $this->get(route('admin.kurikulum.edit', $kurikulum->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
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

        $response = $this->put(route('admin.kurikulum.update', $kurikulum->id), [
            'nama' => 'Kurikulum 2013',
            'kode' => 'KUR-2013',
        ]);

        $response->assertRedirect(route('admin.kurikulum.index'));
        $this->assertDatabaseHas('kurikulum', ['kode' => 'KUR-2013']);
    }

    public function test_destroy_deletes_record(): void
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

        $response = $this->delete(route('admin.kurikulum.destroy', $kurikulum->id));

        $response->assertRedirect(route('admin.kurikulum.index'));
        $this->assertDatabaseMissing('kurikulum', ['id' => $kurikulum->id]);
    }
}
