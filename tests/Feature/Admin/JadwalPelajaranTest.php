<?php

namespace Tests\Feature\Admin;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Kurikulum;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\TahunPelajaran;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalPelajaranTest extends TestCase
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
        $response = $this->get(route('admin.jadwal-pelajaran.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.jadwal-pelajaran.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.jadwal-pelajaran.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $pegawai = Pegawai::create(['nip' => '123456', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1990-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Test', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S1', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);

        $response = $this->post(route('admin.jadwal-pelajaran.store'), [
            'kelas_id' => $kelas->id,
            'mata_pelajaran_id' => $mataPelajaran->id,
            'pegawai_id' => $pegawai->id,
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'semester' => '1',
            'hari' => 'Senin',
            'jam_ke_mulai' => 1,
            'jam_ke_selesai' => 2,
        ]);

        $response->assertRedirect(route('admin.jadwal-pelajaran.index'));
        $this->assertDatabaseHas('jadwal_pelajaran', ['hari' => 'Senin']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.jadwal-pelajaran.store'), []);

        $response->assertSessionHasErrors(['kelas_id', 'mata_pelajaran_id', 'pegawai_id', 'tahun_pelajaran_id', 'semester', 'hari', 'jam_ke_mulai', 'jam_ke_selesai']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $pegawai = Pegawai::create(['nip' => '123456', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1990-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Test', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S1', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $jadwal = JadwalPelajaran::create(['kelas_id' => $kelas->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'pegawai_id' => $pegawai->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'hari' => 'Senin', 'jam_ke_mulai' => 1, 'jam_ke_selesai' => 2]);

        $response = $this->get(route('admin.jadwal-pelajaran.show', $jadwal->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $pegawai = Pegawai::create(['nip' => '123456', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1990-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Test', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S1', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $jadwal = JadwalPelajaran::create(['kelas_id' => $kelas->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'pegawai_id' => $pegawai->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'hari' => 'Senin', 'jam_ke_mulai' => 1, 'jam_ke_selesai' => 2]);

        $response = $this->get(route('admin.jadwal-pelajaran.edit', $jadwal->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $pegawai = Pegawai::create(['nip' => '123456', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1990-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Test', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S1', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $jadwal = JadwalPelajaran::create(['kelas_id' => $kelas->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'pegawai_id' => $pegawai->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'hari' => 'Senin', 'jam_ke_mulai' => 1, 'jam_ke_selesai' => 2]);

        $response = $this->put(route('admin.jadwal-pelajaran.update', $jadwal->id), [
            'kelas_id' => $kelas->id,
            'mata_pelajaran_id' => $mataPelajaran->id,
            'pegawai_id' => $pegawai->id,
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'semester' => '2',
            'hari' => 'Selasa',
            'jam_ke_mulai' => 3,
            'jam_ke_selesai' => 4,
        ]);

        $response->assertRedirect(route('admin.jadwal-pelajaran.index'));
        $this->assertDatabaseHas('jadwal_pelajaran', ['hari' => 'Selasa']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $kurikulum = Kurikulum::create(['nama' => 'Kurikulum Merdeka', 'kode' => 'KUR-MERDEKA', 'tipe_penilaian' => 'KKM', 'tipe_rapor' => 'A', 'komponen_nilai' => [], 'bobot_nilai' => []]);
        $kelas = Kelas::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'kurikulum_id' => $kurikulum->id, 'nama_kelas' => 'X-A', 'tingkat' => '10']);
        $mataPelajaran = MataPelajaran::create(['kurikulum_id' => $kurikulum->id, 'kode' => 'MTK-10', 'nama' => 'Matematika', 'kelompok' => 'A', 'tingkat' => '10']);
        $pegawai = Pegawai::create(['nip' => '123456', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1990-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Test', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S1', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $jadwal = JadwalPelajaran::create(['kelas_id' => $kelas->id, 'mata_pelajaran_id' => $mataPelajaran->id, 'pegawai_id' => $pegawai->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1', 'hari' => 'Senin', 'jam_ke_mulai' => 1, 'jam_ke_selesai' => 2]);

        $response = $this->delete(route('admin.jadwal-pelajaran.destroy', $jadwal->id));

        $response->assertRedirect(route('admin.jadwal-pelajaran.index'));
        $this->assertDatabaseMissing('jadwal_pelajaran', ['id' => $jadwal->id]);
    }
}
