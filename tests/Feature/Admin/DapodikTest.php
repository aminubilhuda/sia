<?php

namespace Tests\Feature\Admin;

use App\DataTransferObjects\SyncResult;
use App\Jobs\SyncAllJob;
use App\Jobs\SyncAnggotaKelasJob;
use App\Jobs\SyncMataPelajaranJob;
use App\Jobs\SyncPesertaDidikJob;
use App\Jobs\SyncSekolahJob;
use App\Models\DapodikSyncLog;
use App\Models\Setting;
use App\Models\SiswaKelas;
use App\Models\User;
use App\Notifications\DapodikSyncComplete;
use App\Services\DapodikService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class DapodikTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate(): void
    {
        $user = User::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        $user->assignRole('super_admin');
        $this->actingAs($user);
    }

    protected function configureDapodik(): void
    {
        $settings = [
            'dapodik_base_url' => 'http://192.168.1.1:5774/WebService',
            'dapodik_api_key' => 'test-token',
            'dapodik_npsn' => '20505005',
            'dapodik_timeout' => '30',
            'dapodik_retry' => '3',
        ];
        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value, 'grup' => 'dapodik']);
        }
        Setting::firstOrCreate(
            ['key' => 'dapodik_entities'],
            ['value' => json_encode(['sekolah', 'peserta_didik', 'pengguna', 'kelas']), 'grup' => 'dapodik'],
        );
    }

    // ── Page Load Tests ──

    public function test_index_requires_auth(): void
    {
        $response = $this->get(route('admin.dapodik.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();
        $response = $this->get(route('admin.dapodik.index'));
        $response->assertStatus(200);
    }

    public function test_settings_requires_auth(): void
    {
        $response = $this->get(route('admin.dapodik.settings'));
        $response->assertRedirect(route('login'));
    }

    public function test_settings_loads(): void
    {
        $this->authenticate();
        $response = $this->get(route('admin.dapodik.settings'));
        $response->assertStatus(200);
    }

    public function test_log_page_loads(): void
    {
        $this->authenticate();
        $response = $this->get(route('admin.dapodik.log'));
        $response->assertStatus(200);
    }

    public function test_log_show_page_loads(): void
    {
        $this->authenticate();
        $log = DapodikSyncLog::create([
            'entity' => 'sekolah',
            'status' => 'success',
            'total' => 1,
            'inserted' => 1,
            'updated' => 0,
            'failed' => 0,
            'errors' => [],
            'message' => 'Berhasil',
            'started_at' => now(),
            'finished_at' => now(),
        ]);
        $response = $this->get(route('admin.dapodik.log.show', $log));
        $response->assertStatus(200);
    }

    public function test_conflict_page_loads(): void
    {
        $this->authenticate();
        $response = $this->get(route('admin.dapodik.conflict'));
        $response->assertStatus(200);
    }

    public function test_index_shows_not_configured_when_missing_settings(): void
    {
        $this->authenticate();
        $response = $this->get(route('admin.dapodik.index'));
        $response->assertDontSee('Sync All');
    }

    public function test_index_shows_sync_all_button_when_configured(): void
    {
        $this->authenticate();
        $this->configureDapodik();
        $response = $this->get(route('admin.dapodik.index'));
        $response->assertSee('Sync All');
    }

    // ── Settings Tests ──

    public function test_settings_update_saves(): void
    {
        $this->authenticate();
        $response = $this->post(route('admin.dapodik.settings.update'), [
            'dapodik_base_url' => 'https://api.example.com',
            'dapodik_api_key' => 'test-key-123',
            'dapodik_npsn' => '12345678',
            'dapodik_timeout' => '30',
            'dapodik_retry' => '3',
            'dapodik_entities' => ['sekolah', 'peserta_didik'],
        ]);
        $response->assertRedirect(route('admin.dapodik.settings'));
        $response->assertSessionHas('success');
        $this->assertEquals('https://api.example.com', Setting::getValue('dapodik_base_url'));
        $this->assertEquals('test-key-123', Setting::getValue('dapodik_api_key'));
        $this->assertEquals('12345678', Setting::getValue('dapodik_npsn'));
    }

    public function test_settings_validates_required_fields(): void
    {
        $this->authenticate();
        $response = $this->post(route('admin.dapodik.settings.update'), [
            'dapodik_base_url' => 'not-a-url',
        ]);
        $response->assertSessionHasErrors(['dapodik_base_url']);
    }

    // ── Sync Trigger Tests ──

    public function test_trigger_sync_all_dispatches_job(): void
    {
        $this->authenticate();
        $this->configureDapodik();

        Bus::fake();
        $response = $this->post(route('admin.dapodik.sync'), ['entity' => 'all']);
        $response->assertRedirect(route('admin.dapodik.index'));
        Bus::assertDispatched(SyncAllJob::class);
    }

    public function test_trigger_sync_sekolah_dispatches_job(): void
    {
        $this->authenticate();
        $this->configureDapodik();

        Bus::fake();
        $response = $this->post(route('admin.dapodik.sync'), ['entity' => 'sekolah']);
        $response->assertRedirect(route('admin.dapodik.index'));
        Bus::assertDispatched(SyncSekolahJob::class);
    }

    public function test_trigger_sync_peserta_didik_dispatches_job(): void
    {
        $this->authenticate();
        $this->configureDapodik();

        Bus::fake();
        $response = $this->post(route('admin.dapodik.sync'), ['entity' => 'peserta_didik']);
        $response->assertRedirect(route('admin.dapodik.index'));
        Bus::assertDispatched(SyncPesertaDidikJob::class);
    }

    public function test_trigger_sync_mata_pelajaran_dispatches_job(): void
    {
        $this->authenticate();
        $this->configureDapodik();

        Bus::fake();
        $response = $this->post(route('admin.dapodik.sync'), ['entity' => 'mata_pelajaran']);
        $response->assertRedirect(route('admin.dapodik.index'));
        Bus::assertDispatched(SyncMataPelajaranJob::class);
    }

    public function test_trigger_sync_anggota_kelas_dispatches_job(): void
    {
        $this->authenticate();
        $this->configureDapodik();

        Bus::fake();
        $response = $this->post(route('admin.dapodik.sync'), ['entity' => 'anggota_kelas']);
        $response->assertRedirect(route('admin.dapodik.index'));
        Bus::assertDispatched(SyncAnggotaKelasJob::class);
    }

    public function test_sync_result_anggota_kelas(): void
    {
        $result = SyncResult::success('anggota_kelas', inserted: 10, updated: 2, message: '10 baru, 2 diperbarui');
        $this->assertEquals('anggota_kelas', $result->entity);
        $this->assertEquals('success', $result->status);
        $this->assertEquals(12, $result->total);
    }

    public function test_siswa_kelas_model_has_dapodik_id(): void
    {
        $model = new SiswaKelas;
        $this->assertContains('dapodik_id', $model->getFillable());
    }

    // ── SyncResult DTO Tests ──

    public function test_sync_result_success(): void
    {
        $result = SyncResult::success('sekolah', inserted: 1, updated: 2, message: 'OK');
        $this->assertEquals('sekolah', $result->entity);
        $this->assertEquals('success', $result->status);
        $this->assertEquals(3, $result->total);
        $this->assertEquals(1, $result->inserted);
        $this->assertEquals(2, $result->updated);
        $this->assertEquals(0, $result->failed);
    }

    public function test_sync_result_error(): void
    {
        $result = SyncResult::error('sekolah', 'Server error', [['error' => 'Connection failed']]);
        $this->assertEquals('error', $result->status);
        $this->assertEquals('Server error', $result->message);
        $this->assertEquals(1, $result->failed);
    }

    public function test_sync_result_partial(): void
    {
        $result = SyncResult::partial('kelas', inserted: 5, updated: 3, failed: 2, errors: [['error' => 'skip']]);
        $this->assertEquals('partial', $result->status);
        $this->assertEquals(10, $result->total);
        $this->assertEquals(2, $result->failed);
    }

    // ── Notification Tests ──

    public function test_dapodik_sync_complete_notification_sent(): void
    {
        Notification::fake();

        $admin = User::factory()->create();
        $this->seed(RolePermissionSeeder::class);
        $admin->givePermissionTo('dapodik.view');

        $result = SyncResult::success('sekolah', inserted: 1, updated: 0, message: 'Sekolah sync OK');
        $admin->notify(new DapodikSyncComplete($result));

        Notification::assertSentTo(
            $admin,
            DapodikSyncComplete::class,
            function ($notification) {
                return $notification->result->entity === 'sekolah'
                    && $notification->result->status === 'success'
                    && $notification->result->inserted === 1;
            }
        );
    }

    // ── DapodikSyncLog Model Tests ──

    public function test_dapodik_sync_log_created(): void
    {
        $log = DapodikSyncLog::create([
            'entity' => 'sekolah',
            'status' => 'success',
            'total' => 5,
            'inserted' => 3,
            'updated' => 2,
            'failed' => 0,
            'errors' => [],
            'message' => 'Test log',
            'started_at' => now(),
            'finished_at' => now(),
        ]);

        $this->assertDatabaseHas('dapodik_sync_logs', [
            'id' => $log->id,
            'entity' => 'sekolah',
            'status' => 'success',
        ]);
    }

    // ── DapodikService Construction ──

    public function test_dapodik_service_configured_check(): void
    {
        $service = new DapodikService;
        $this->assertFalse($service->isConfigured());

        $this->configureDapodik();
        $service = new DapodikService;
        $this->assertTrue($service->isConfigured());
    }

    // ── Notification read-all Test ──

    public function test_notifications_read_all(): void
    {
        $this->authenticate();
        $admin = auth()->user();

        $result = SyncResult::success('sekolah', inserted: 1, updated: 0, message: 'OK');
        $admin->notify(new DapodikSyncComplete($result));

        $this->assertEquals(1, $admin->unreadNotifications->count());

        $response = $this->post(route('admin.notifications.read-all'));
        $response->assertSessionHas('success');

        $admin->refresh();
        $this->assertEquals(0, $admin->unreadNotifications->count());
    }

    // ── Config file exists ──

    public function test_dapodik_config_file_exists(): void
    {
        $config = config('dapodik');
        $this->assertIsArray($config);
        $this->assertArrayHasKey('base_url', $config);
        $this->assertArrayHasKey('rate_limit_per_minute', $config);
    }
}
