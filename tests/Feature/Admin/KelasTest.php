<?php

namespace Tests\Feature\Admin;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Kurikulum;
use App\Models\TahunPelajaran;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KelasTest extends TestCase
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
        $response = $this->get(route('admin.kelas.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.kelas.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.kelas.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create([
            'nama' => '2025/2026',
            'tanggal_mulai' => '2025-07-01',
            'tanggal_selesai' => '2026-06-30',
            'semester_aktif' => '1',
        ]);

        $kurikulum = Kurikulum::create([
            'nama' => 'Kurikulum Merdeka',
            'kode' => 'KUR-MERDEKA',
            'tipe_penilaian' => 'KKM',
            'tipe_rapor' => 'A',
            'komponen_nilai' => [],
            'bobot_nilai' => [],
        ]);

        $jurusan = Jurusan::create(['kode' => 'IPA', 'nama' => 'IPA']);

        $response = $this->post(route('admin.kelas.store'), [
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'kurikulum_id' => $kurikulum->id,
            'nama_kelas' => 'X-A',
            'tingkat' => '10',
            'jurusan_id' => $jurusan->id,
            'kapasitas' => 36,
            'ruangan' => 'Ruang 101',
        ]);

        $response->assertRedirect(route('admin.kelas.index'));
        $this->assertDatabaseHas('kelas', ['nama_kelas' => 'X-A']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.kelas.store'), []);

        $response->assertSessionHasErrors(['tahun_pelajaran_id', 'kurikulum_id', 'nama_kelas', 'tingkat']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);

        $url = route('admin.kelas.show', ['kela' => $kelas->id]);
        $response = $this->get($url);

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);

        $response = $this->get('/admin/kelas/'.$kelas->id);

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);

        $response = $this->put(route('admin.kelas.update', $kelas->id), [
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'kurikulum_id' => $kurikulum->id,
            'nama_kelas' => 'X-B',
            'tingkat' => '10',
        ]);

        $response->assertRedirect(route('admin.kelas.index'));
        $this->assertDatabaseHas('kelas', ['nama_kelas' => 'X-B']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);

        $response = $this->delete(route('admin.kelas.destroy', ['kela' => $kelas->id]));

        $response->assertRedirect(route('admin.kelas.index'));
        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
    }
}
