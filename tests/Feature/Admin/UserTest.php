<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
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
        $response = $this->get(route('admin.users.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.users.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.users.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.users.store'), [
            'name' => 'New User',
            'email' => 'newuser@test.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'super_admin',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'newuser@test.com']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.users.store'), []);

        $response->assertSessionHasErrors(['name', 'email', 'password', 'role']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $user = User::factory()->create();

        $response = $this->get(route('admin.users.show', $user->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $user = User::factory()->create();

        $response = $this->get(route('admin.users.edit', $user->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $user = User::factory()->create([
            'email' => 'update-test@example.com',
        ]);

        $response = $this->put(route('admin.users.update', $user->id), [
            'name' => 'Updated Name',
            'email' => 'update-test@example.com',
            'role' => 'super_admin',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['name' => 'Updated Name']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $user = User::factory()->create();

        $response = $this->delete(route('admin.users.destroy', $user->id));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertSoftDeleted($user);
    }
}
