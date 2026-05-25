<?php

namespace Tests\Feature\Admin;

use App\Models\PembayaranSpp;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use App\Models\TahunPelajaran;
use App\Models\TarifSpp;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembayaranSppTest extends TestCase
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
        $response = $this->get(route('admin.pembayaran-spp.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.pembayaran-spp.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.pembayaran-spp.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $tagihan = TagihanSpp::create(['siswa_id' => $siswa->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'bulan' => 7, 'tahun' => 2025, 'tarif_spp_id' => $tarif->id, 'nominal_tagihan' => 200000, 'nominal_akhir' => 200000, 'status' => 'Belum Lunas', 'tanggal_jatuh_tempo' => '2025-07-10']);

        $response = $this->post(route('admin.pembayaran-spp.store'), [
            'tagihan_spp_id' => $tagihan->id,
            'siswa_id' => $siswa->id,
            'nomor_kwitansi' => 'KW-2025-001',
            'tanggal_bayar' => '2025-07-05',
            'nominal_bayar' => 200000,
            'metode_bayar' => 'Tunai',
        ]);

        $response->assertRedirect(route('admin.pembayaran-spp.index'));
        $this->assertDatabaseHas('pembayaran_spp', ['nomor_kwitansi' => 'KW-2025-001']);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.pembayaran-spp.store'), []);

        $response->assertSessionHasErrors(['tagihan_spp_id', 'siswa_id', 'nomor_kwitansi', 'tanggal_bayar', 'nominal_bayar', 'metode_bayar']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $tagihan = TagihanSpp::create(['siswa_id' => $siswa->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'bulan' => 7, 'tahun' => 2025, 'tarif_spp_id' => $tarif->id, 'nominal_tagihan' => 200000, 'nominal_akhir' => 200000, 'status' => 'Belum Lunas', 'tanggal_jatuh_tempo' => '2025-07-10']);
        $pembayaran = PembayaranSpp::create(['tagihan_spp_id' => $tagihan->id, 'siswa_id' => $siswa->id, 'nomor_kwitansi' => 'KW-2025-001', 'tanggal_bayar' => '2025-07-05', 'nominal_bayar' => 200000, 'metode_bayar' => 'Tunai', 'diterima_oleh' => $authUser->id]);

        $response = $this->get(route('admin.pembayaran-spp.show', $pembayaran->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $tagihan = TagihanSpp::create(['siswa_id' => $siswa->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'bulan' => 7, 'tahun' => 2025, 'tarif_spp_id' => $tarif->id, 'nominal_tagihan' => 200000, 'nominal_akhir' => 200000, 'status' => 'Belum Lunas', 'tanggal_jatuh_tempo' => '2025-07-10']);
        $pembayaran = PembayaranSpp::create(['tagihan_spp_id' => $tagihan->id, 'siswa_id' => $siswa->id, 'nomor_kwitansi' => 'KW-2025-001', 'tanggal_bayar' => '2025-07-05', 'nominal_bayar' => 200000, 'metode_bayar' => 'Tunai', 'diterima_oleh' => $authUser->id]);

        $response = $this->get(route('admin.pembayaran-spp.edit', $pembayaran->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $tagihan = TagihanSpp::create(['siswa_id' => $siswa->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'bulan' => 7, 'tahun' => 2025, 'tarif_spp_id' => $tarif->id, 'nominal_tagihan' => 200000, 'nominal_akhir' => 200000, 'status' => 'Belum Lunas', 'tanggal_jatuh_tempo' => '2025-07-10']);
        $pembayaran = PembayaranSpp::create(['tagihan_spp_id' => $tagihan->id, 'siswa_id' => $siswa->id, 'nomor_kwitansi' => 'KW-2025-001', 'tanggal_bayar' => '2025-07-05', 'nominal_bayar' => 200000, 'metode_bayar' => 'Tunai', 'diterima_oleh' => $authUser->id]);

        $response = $this->put(route('admin.pembayaran-spp.update', $pembayaran->id), [
            'tagihan_spp_id' => $tagihan->id,
            'siswa_id' => $siswa->id,
            'nomor_kwitansi' => 'KW-2025-001',
            'tanggal_bayar' => '2025-07-06',
            'nominal_bayar' => 200000,
            'metode_bayar' => 'Transfer',
        ]);

        $response->assertRedirect(route('admin.pembayaran-spp.index'));
        $this->assertDatabaseHas('pembayaran_spp', ['metode_bayar' => 'Transfer']);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $tahunPelajaran = TahunPelajaran::create(['nama' => '2025/2026', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => '2026-06-30', 'semester_aktif' => '1']);
        $tarif = TarifSpp::create(['tahun_pelajaran_id' => $tahunPelajaran->id, 'tingkat' => '1', 'nama_tarif' => 'SPP Kelas 10', 'nominal' => 200000]);
        $siswa = Siswa::create(['nis' => '2025001', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-01-15', 'agama' => 'Islam', 'alamat' => 'Jl. Merdeka No. 10', 'tanggal_masuk' => '2025-07-01', 'status' => 'Aktif']);
        $tagihan = TagihanSpp::create(['siswa_id' => $siswa->id, 'tahun_pelajaran_id' => $tahunPelajaran->id, 'bulan' => 7, 'tahun' => 2025, 'tarif_spp_id' => $tarif->id, 'nominal_tagihan' => 200000, 'nominal_akhir' => 200000, 'status' => 'Belum Lunas', 'tanggal_jatuh_tempo' => '2025-07-10']);
        $pembayaran = PembayaranSpp::create(['tagihan_spp_id' => $tagihan->id, 'siswa_id' => $siswa->id, 'nomor_kwitansi' => 'KW-2025-001', 'tanggal_bayar' => '2025-07-05', 'nominal_bayar' => 200000, 'metode_bayar' => 'Tunai', 'diterima_oleh' => $authUser->id]);

        $response = $this->delete(route('admin.pembayaran-spp.destroy', $pembayaran->id));

        $response->assertRedirect(route('admin.pembayaran-spp.index'));
        $this->assertDatabaseMissing('pembayaran_spp', ['id' => $pembayaran->id]);
    }
}
