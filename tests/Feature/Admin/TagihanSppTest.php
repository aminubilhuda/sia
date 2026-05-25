<?php

namespace Tests\Feature\Admin;

use App\Models\Siswa;
use App\Models\TagihanSpp;
use App\Models\TahunPelajaran;
use App\Models\TarifSpp;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagihanSppTest extends TestCase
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
        $response = $this->get(route('admin.tagihan-spp.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.tagihan-spp.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.tagihan-spp.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);

        $response = $this->post(route('admin.tagihan-spp.store'), [
            'siswa_id' => $siswa->id,
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'bulan' => 7,
            'tahun' => 2025,
            'tarif_spp_id' => $tarif->id,
            'nominal_tagihan' => 200000,
            'status' => 'Belum Lunas',
            'tanggal_jatuh_tempo' => '2025-07-10',
        ]);

        $response->assertRedirect(route('admin.tagihan-spp.index'));
        $this->assertDatabaseHas('tagihan_spp', ['nominal_akhir' => 200000]);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.tagihan-spp.store'), []);

        $response->assertSessionHasErrors(['siswa_id', 'tahun_pelajaran_id', 'bulan', 'tahun', 'tarif_spp_id', 'nominal_tagihan', 'status', 'tanggal_jatuh_tempo']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $tagihan = TagihanSpp::create(['siswa_id' => $siswa->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'bulan' => 7, 'tahun' => 2025, 'tarif_spp_id' => $tarif->id, 'nominal_tagihan' => 200000, 'nominal_akhir' => 200000, 'status' => 'Belum Lunas', 'tanggal_jatuh_tempo' => '2025-07-10']);

        $response = $this->get(route('admin.tagihan-spp.show', $tagihan->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $tagihan = TagihanSpp::create(['siswa_id' => $siswa->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'bulan' => 7, 'tahun' => 2025, 'tarif_spp_id' => $tarif->id, 'nominal_tagihan' => 200000, 'nominal_akhir' => 200000, 'status' => 'Belum Lunas', 'tanggal_jatuh_tempo' => '2025-07-10']);

        $response = $this->get(route('admin.tagihan-spp.edit', $tagihan->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $tagihan = TagihanSpp::create(['siswa_id' => $siswa->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'bulan' => 7, 'tahun' => 2025, 'tarif_spp_id' => $tarif->id, 'nominal_tagihan' => 200000, 'nominal_akhir' => 200000, 'status' => 'Belum Lunas', 'tanggal_jatuh_tempo' => '2025-07-10']);

        $response = $this->put(route('admin.tagihan-spp.update', $tagihan->id), [
            'siswa_id' => $siswa->id,
            'tahun_pelajaran_id' => $tahunPelajaran->id,
            'bulan' => 8,
            'tahun' => 2025,
            'tarif_spp_id' => $tarif->id,
            'nominal_tagihan' => 200000,
            'status' => 'Belum Lunas',
            'tanggal_jatuh_tempo' => '2025-08-10',
        ]);

        $response->assertRedirect(route('admin.tagihan-spp.index'));
        $this->assertDatabaseHas('tagihan_spp', ['bulan' => 8]);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $tagihan = TagihanSpp::create(['siswa_id' => $siswa->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'bulan' => 7, 'tahun' => 2025, 'tarif_spp_id' => $tarif->id, 'nominal_tagihan' => 200000, 'nominal_akhir' => 200000, 'status' => 'Belum Lunas', 'tanggal_jatuh_tempo' => '2025-07-10']);

        $response = $this->delete(route('admin.tagihan-spp.destroy', $tagihan->id));

        $response->assertRedirect(route('admin.tagihan-spp.index'));
        $this->assertDatabaseMissing('tagihan_spp', ['id' => $tagihan->id]);
    }
}
