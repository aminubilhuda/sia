<?php

namespace Tests\Feature\Admin;

use App\Models\KomponenGaji;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KomponenGajiTest extends TestCase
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
        $response = $this->get(route('admin.komponen-gaji.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.komponen-gaji.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.komponen-gaji.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.komponen-gaji.store'), [
            'nama' => 'Gaji Pokok',
            'tipe' => 'penghasilan',
            'kategori' => 'Tetap',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.komponen-gaji.index'));
        $this->assertDatabaseHas('komponen_gaji', ['nama' => 'Gaji Pokok']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.komponen-gaji.store'), []);

        $response->assertSessionHasErrors(['nama', 'tipe', 'kategori']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $komponen = KomponenGaji::create(['nama' => 'Gaji Pokok', 'tipe' => 'penghasilan', 'kategori' => 'Tetap']);

        $response = $this->get(route('admin.komponen-gaji.show', $komponen->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $komponen = KomponenGaji::create(['nama' => 'Gaji Pokok', 'tipe' => 'penghasilan', 'kategori' => 'Tetap']);

        $response = $this->get(route('admin.komponen-gaji.edit', $komponen->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $komponen = KomponenGaji::create(['nama' => 'Gaji Pokok', 'tipe' => 'penghasilan', 'kategori' => 'Tetap']);

        $response = $this->put(route('admin.komponen-gaji.update', $komponen->id), [
            'nama' => 'Tunjangan',
            'tipe' => 'penghasilan',
            'kategori' => 'Variabel',
        ]);

        $response->assertRedirect(route('admin.komponen-gaji.index'));
        $this->assertDatabaseHas('komponen_gaji', ['nama' => 'Tunjangan']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $komponen = KomponenGaji::create(['nama' => 'Gaji Pokok', 'tipe' => 'penghasilan', 'kategori' => 'Tetap']);

        $response = $this->delete(route('admin.komponen-gaji.destroy', $komponen->id));

        $response->assertRedirect(route('admin.komponen-gaji.index'));
        $this->assertDatabaseMissing('komponen_gaji', ['id' => $komponen->id]);
    }
}
