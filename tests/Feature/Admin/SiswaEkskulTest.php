<?php

namespace Tests\Feature\Admin;

use App\Models\Ekstrakurikuler;
use App\Models\Pegawai;
use App\Models\Siswa;
use App\Models\SiswaEkskul;
use App\Models\TahunPelajaran;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaEkskulTest extends TestCase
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
        $response = $this->get(route('admin.siswa-ekskul.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.siswa-ekskul.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.siswa-ekskul.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $ekskul = Ekstrakurikuler::create(['nama' => 'Pramuka', 'pembina_id' => $pegawai->id]);
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);

        $response = $this->post(route('admin.siswa-ekskul.store'), [
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $ekskul->id,
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'semester' => '1',
        ]);

        $response->assertRedirect(route('admin.siswa-ekskul.index'));
        $this->assertDatabaseHas('siswa_ekskul', ['siswa_id' => $siswa->id]);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.siswa-ekskul.store'), []);

        $response->assertSessionHasErrors(['siswa_id', 'ekstrakurikuler_id', 'tahun_pelajaran_id', 'semester']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $ekskul = Ekstrakurikuler::create(['nama' => 'Pramuka', 'pembina_id' => $pegawai->id]);
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $siswaEkskul = SiswaEkskul::create(['siswa_id' => $siswa->id, 'ekstrakurikuler_id' => $ekskul->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1']);

        $response = $this->get(route('admin.siswa-ekskul.show', $siswaEkskul->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $ekskul = Ekstrakurikuler::create(['nama' => 'Pramuka', 'pembina_id' => $pegawai->id]);
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $siswaEkskul = SiswaEkskul::create(['siswa_id' => $siswa->id, 'ekstrakurikuler_id' => $ekskul->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1']);

        $response = $this->get(route('admin.siswa-ekskul.edit', $siswaEkskul->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $ekskul = Ekstrakurikuler::create(['nama' => 'Pramuka', 'pembina_id' => $pegawai->id]);
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $siswaEkskul = SiswaEkskul::create(['siswa_id' => $siswa->id, 'ekstrakurikuler_id' => $ekskul->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1']);

        $response = $this->put(route('admin.siswa-ekskul.update', $siswaEkskul->id), [
            'siswa_id' => $siswa->id,
            'ekstrakurikuler_id' => $ekskul->id,
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'semester' => '2',
        ]);

        $response->assertRedirect(route('admin.siswa-ekskul.index'));
        $this->assertDatabaseHas('siswa_ekskul', ['semester' => '2']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $ekskul = Ekstrakurikuler::create(['nama' => 'Pramuka', 'pembina_id' => $pegawai->id]);
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $siswaEkskul = SiswaEkskul::create(['siswa_id' => $siswa->id, 'ekstrakurikuler_id' => $ekskul->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'semester' => '1']);

        $response = $this->delete(route('admin.siswa-ekskul.destroy', $siswaEkskul->id));

        $response->assertRedirect(route('admin.siswa-ekskul.index'));
        $this->assertDatabaseMissing('siswa_ekskul', ['id' => $siswaEkskul->id]);
    }
}
