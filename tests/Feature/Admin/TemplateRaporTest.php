<?php

namespace Tests\Feature\Admin;

use App\Models\Kurikulum;
use App\Models\TemplateRapor;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateRaporTest extends TestCase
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
        $response = $this->get(route('admin.template-rapor.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.template-rapor.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.template-rapor.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $kurikulum = Kurikulum::factory()->create();

        $response = $this->post(route('admin.template-rapor.store'), [
            'kurikulum_id' => $kurikulum->id,
            'tipe' => 'A',
            'nama' => 'Template K-13 SMA',
            'jenjang' => 'SMA',
        ]);

        $response->assertRedirect(route('admin.template-rapor.index'));
        $this->assertDatabaseHas('template_rapor', ['nama' => 'Template K-13 SMA']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.template-rapor.store'), []);

        $response->assertSessionHasErrors(['kurikulum_id', 'tipe', 'nama']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $template = TemplateRapor::factory()->create();

        $response = $this->get(route('admin.template-rapor.show', $template));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $template = TemplateRapor::factory()->create();

        $response = $this->get(route('admin.template-rapor.edit', $template));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $template = TemplateRapor::factory()->create(['nama' => 'Old Name']);

        $response = $this->put(route('admin.template-rapor.update', $template), [
            'kurikulum_id' => $template->kurikulum_id,
            'tipe' => 'B',
            'nama' => 'New Name',
            'jenjang' => 'SMP',
        ]);

        $response->assertRedirect(route('admin.template-rapor.index'));
        $this->assertDatabaseHas('template_rapor', ['id' => $template->id, 'nama' => 'New Name']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $template = TemplateRapor::factory()->create();

        $response = $this->delete(route('admin.template-rapor.destroy', $template));

        $response->assertRedirect(route('admin.template-rapor.index'));
        $this->assertDatabaseMissing('template_rapor', ['id' => $template->id]);
    }
}
