<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_loads(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
    }

    public function test_authenticate_success(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@siakad.sch.id',
            'password' => bcrypt('password'),
        ]);

        $this->seed(RolePermissionSeeder::class);

        $user->assignRole('super_admin');

        $response = $this->post(route('login'), [
            'email' => 'admin@siakad.sch.id',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_authenticate_fail(): void
    {
        $response = $this->post(route('login'), [
            'email' => 'wrong@email.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->post(route('admin.logout'));

        $response->assertRedirect('/');
        $this->assertGuest();
    }
}
