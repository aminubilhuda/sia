<?php

namespace Tests\Feature\Admin;

use App\Models\Kelas;
use App\Models\Kurikulum;
use App\Models\MataPelajaran;
use App\Models\RekapNilai;
use App\Models\Siswa;
use App\Models\TahunPelajaran;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RekapNilaiTest extends TestCase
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
        $response = $this->get(route('admin.rekap-nilai.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.rekap-nilai.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.rekap-nilai.create'));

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

        $response = $this->post(route('admin.rekap-nilai.store'), [
            'siswa_id' => $siswa->id,
            'mata_pelajaran_id' => $mataPelajaran->id,
            'kelas_id' => $kelas->id,
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'semester' => '1',
            'nilai_akhir' => 85,
        ]);

        $response->assertRedirect(route('admin.rekap-nilai.index'));
        $this->assertDatabaseHas('rekap_nilai', ['nilai_akhir' => 85]);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.rekap-nilai.store'), []);

        $response->assertSessionHasErrors(['siswa_id', 'mata_pelajaran_id', 'kelas_id', 'tahun_pelajaran_id', 'semester', 'nilai_akhir']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $rekap = RekapNilai::create(['siswa_id' => $siswa->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'kelas_id' => $kelas->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'nilai_akhir' => 85]);

        $response = $this->get(route('admin.rekap-nilai.show', $rekap->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $rekap = RekapNilai::create(['siswa_id' => $siswa->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'kelas_id' => $kelas->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'nilai_akhir' => 85]);

        $response = $this->get(route('admin.rekap-nilai.edit', $rekap->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $rekap = RekapNilai::create(['siswa_id' => $siswa->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'kelas_id' => $kelas->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'nilai_akhir' => 85]);

        $response = $this->put(route('admin.rekap-nilai.update', $rekap->id), [
            'siswa_id' => $siswa->id,
            'mata_pelajaran_id' => $mataPelajaran->id,
            'kelas_id' => $kelas->id,
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'semester' => '1',
            'nilai_akhir' => 92,
        ]);

        $response->assertRedirect(route('admin.rekap-nilai.index'));
        $this->assertDatabaseHas('rekap_nilai', ['nilai_akhir' => 92]);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $rekap = RekapNilai::create(['siswa_id' => $siswa->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'kelas_id' => $kelas->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'nilai_akhir' => 85]);

        $response = $this->delete(route('admin.rekap-nilai.destroy', $rekap->id));

        $response->assertRedirect(route('admin.rekap-nilai.index'));
        $this->assertDatabaseMissing('rekap_nilai', ['id' => $rekap->id]);
    }
}
