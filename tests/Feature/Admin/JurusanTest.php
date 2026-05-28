<?php

namespace Tests\Feature\Admin;

use App\Models\Jurusan;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JurusanTest extends TestCase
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
        $response = $this->get(route('admin.jurusan.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.jurusan.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.jurusan.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.jurusan.store'), [
            'kode' => 'IPA',
            'nama' => 'Ilmu Pengetahuan Alam',
            'deskripsi' => 'Jurusan IPA',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.jurusan.index'));
        $this->assertDatabaseHas('jurusans', ['kode' => 'IPA']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.jurusan.store'), []);

        $response->assertSessionHasErrors(['kode', 'nama']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $jurusan = Jurusan::create(['kode' => 'IPA', 'nama' => 'Ilmu Pengetahuan Alam']);

        $response = $this->get(route('admin.jurusan.show', $jurusan->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $jurusan = Jurusan::create(['kode' => 'IPA', 'nama' => 'Ilmu Pengetahuan Alam']);

        $response = $this->get(route('admin.jurusan.edit', $jurusan->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $jurusan = Jurusan::create(['kode' => 'IPA', 'nama' => 'Ilmu Pengetahuan Alam']);

        $response = $this->put(route('admin.jurusan.update', $jurusan->id), [
            'kode' => 'IPS',
            'nama' => 'Ilmu Pengetahuan Sosial',
        ]);

        $response->assertRedirect(route('admin.jurusan.index'));
        $this->assertDatabaseHas('jurusans', ['kode' => 'IPS']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $jurusan = Jurusan::create(['kode' => 'IPA', 'nama' => 'Ilmu Pengetahuan Alam']);

        $response = $this->delete(route('admin.jurusan.destroy', $jurusan->id));

        $response->assertRedirect(route('admin.jurusan.index'));
        $this->assertDatabaseMissing('jurusans', ['id' => $jurusan->id]);
    }
}
