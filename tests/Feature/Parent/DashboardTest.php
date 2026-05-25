<?php

namespace Tests\Feature\Parent;

use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function createParentUser(): User
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('orang_tua');

        $siswa = Siswa::factory()->create();
        OrangTua::factory()->create(['user_id' => $user->id, 'siswa_id' => $siswa->id]);

        $this->actingAs($user);

        return $user;
    }

    public function test_dashboard_requires_auth(): void
    {
        $response = $this->get(route('parent.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_dashboard_loads_with_children(): void
    {
        $this->createParentUser();

        $response = $this->get(route('parent.dashboard'));

        $response->assertStatus(200);
    }

    public function test_non_parent_redirected(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user);

        $response = $this->get(route('parent.dashboard'));

        $response->assertRedirect(route('admin.dashboard'));
    }
}
