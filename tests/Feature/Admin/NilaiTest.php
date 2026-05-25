<?php

namespace Tests\Feature\Admin;

use App\Models\Kelas;
use App\Models\Kurikulum;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\TahunPelajaran;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NilaiTest extends TestCase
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
        $response = $this->get(route('admin.nilai.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.nilai.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.nilai.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);

        $response = $this->post(route('admin.nilai.store'), [
            'siswa_id' => $siswa->id,
            'mata_pelajaran_id' => $mataPelajaran->id,
            'kelas_id' => $kelas->id,
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'semester' => '1',
            'komponen' => 'UH-1',
            'nilai' => 85,
        ]);

        $response->assertRedirect(route('admin.nilai.index'));
        $this->assertDatabaseHas('nilai', ['komponen' => 'UH-1']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.nilai.store'), []);

        $response->assertSessionHasErrors(['siswa_id', 'mata_pelajaran_id', 'kelas_id', 'tahun_pelajaran_id', 'semester', 'komponen', 'nilai']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $nilai = Nilai::create(['siswa_id' => $siswa->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'kelas_id' => $kelas->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'komponen' => 'UH-1', 'nilai' => 85, 'input_oleh' => $authUser->id]);

        $response = $this->get(route('admin.nilai.show', $nilai->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $nilai = Nilai::create(['siswa_id' => $siswa->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'kelas_id' => $kelas->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'komponen' => 'UH-1', 'nilai' => 85, 'input_oleh' => $authUser->id]);

        $response = $this->get(route('admin.nilai.edit', $nilai->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $nilai = Nilai::create(['siswa_id' => $siswa->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'kelas_id' => $kelas->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'komponen' => 'UH-1', 'nilai' => 85, 'input_oleh' => $authUser->id]);

        $response = $this->put(route('admin.nilai.update', $nilai->id), [
            'siswa_id' => $siswa->id,
            'mata_pelajaran_id' => $mataPelajaran->id,
            'kelas_id' => $kelas->id,
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'semester' => '1',
            'komponen' => 'UH-2',
            'nilai' => 90,
        ]);

        $response->assertRedirect(route('admin.nilai.index'));
        $this->assertDatabaseHas('nilai', ['komponen' => 'UH-2']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $nilai = Nilai::create(['siswa_id' => $siswa->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'kelas_id' => $kelas->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'komponen' => 'UH-1', 'nilai' => 85, 'input_oleh' => $authUser->id]);

        $response = $this->delete(route('admin.nilai.destroy', $nilai->id));

        $response->assertRedirect(route('admin.nilai.index'));
        $this->assertDatabaseMissing('nilai', ['id' => $nilai->id]);
    }
}
