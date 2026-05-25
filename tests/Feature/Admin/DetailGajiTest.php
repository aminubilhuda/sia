<?php

namespace Tests\Feature\Admin;

use App\Models\DetailGaji;
use App\Models\GajiPegawai;
use App\Models\KomponenGaji;
use App\Models\Pegawai;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailGajiTest extends TestCase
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
        $response = $this->get(route('admin.detail-gaji.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_index_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.detail-gaji.index'));

        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->authenticate();

        $response = $this->get(route('admin.detail-gaji.create'));

        $response->assertStatus(200);
    }

    public function test_store_creates_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $komponen = KomponenGaji::create(['nama' => 'Gaji Pokok', 'tipe' => 'penghasilan', 'kategori' => 'Tetap']);
        $gaji = GajiPegawai::create(['pegawai_id' => $pegawai->id, 'periode_bulan' => 7, 'periode_tahun' => 2025, 'total_penghasilan' => 5000000, 'total_potongan' => 500000, 'gaji_bersih' => 4500000, 'status' => 'Dibayar', 'dibuat_oleh' => $authUser->id]);

        $response = $this->post(route('admin.detail-gaji.store'), [
            'gaji_pegawai_id' => $gaji->id,
            'komponen_gaji_id' => $komponen->id,
            'nominal' => 3000000,
            'keterangan' => 'Gaji pokok Juli 2025',
        ]);

        $response->assertRedirect(route('admin.detail-gaji.index'));
        $this->assertDatabaseHas('detail_gaji', ['nominal' => 3000000]);
    }

    public function test_store_validates_required(): void
    {
        $this->authenticate();

        $response = $this->post(route('admin.detail-gaji.store'), []);

        $response->assertSessionHasErrors(['gaji_pegawai_id', 'komponen_gaji_id', 'nominal']);
    }

    public function test_show_loads(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $komponen = KomponenGaji::create(['nama' => 'Gaji Pokok', 'tipe' => 'penghasilan', 'kategori' => 'Tetap']);
        $gaji = GajiPegawai::create(['pegawai_id' => $pegawai->id, 'periode_bulan' => 7, 'periode_tahun' => 2025, 'total_penghasilan' => 5000000, 'total_potongan' => 500000, 'gaji_bersih' => 4500000, 'status' => 'Dibayar', 'dibuat_oleh' => $authUser->id]);
        $detail = DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponen->id, 'nominal' => 3000000]);

        $response = $this->get(route('admin.detail-gaji.show', $detail->id));

        $response->assertStatus(200);
    }

    public function test_edit_loads(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $komponen = KomponenGaji::create(['nama' => 'Gaji Pokok', 'tipe' => 'penghasilan', 'kategori' => 'Tetap']);
        $gaji = GajiPegawai::create(['pegawai_id' => $pegawai->id, 'periode_bulan' => 7, 'periode_tahun' => 2025, 'total_penghasilan' => 5000000, 'total_potongan' => 500000, 'gaji_bersih' => 4500000, 'status' => 'Dibayar', 'dibuat_oleh' => $authUser->id]);
        $detail = DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponen->id, 'nominal' => 3000000]);

        $response = $this->get(route('admin.detail-gaji.edit', $detail->id));

        $response->assertStatus(200);
    }

    public function test_update_updates_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $komponen = KomponenGaji::create(['nama' => 'Gaji Pokok', 'tipe' => 'penghasilan', 'kategori' => 'Tetap']);
        $gaji = GajiPegawai::create(['pegawai_id' => $pegawai->id, 'periode_bulan' => 7, 'periode_tahun' => 2025, 'total_penghasilan' => 5000000, 'total_potongan' => 500000, 'gaji_bersih' => 4500000, 'status' => 'Dibayar', 'dibuat_oleh' => $authUser->id]);
        $detail = DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponen->id, 'nominal' => 3000000]);

        $response = $this->put(route('admin.detail-gaji.update', $detail->id), [
            'gaji_pegawai_id' => $gaji->id,
            'komponen_gaji_id' => $komponen->id,
            'nominal' => 3500000,
            'keterangan' => 'Gaji pokok + tunjangan',
        ]);

        $response->assertRedirect(route('admin.detail-gaji.index'));
        $this->assertDatabaseHas('detail_gaji', ['nominal' => 3500000]);
    }

    public function test_destroy_deletes_record(): void
    {
        $this->authenticate();

        $authUser = User::factory()->create();
        $pegawai = Pegawai::create(['nip' => '198001012025011001', 'nama_lengkap' => 'John Doe', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '1980-01-01', 'agama' => 'Islam', 'alamat' => 'Jl. Pegawai No. 1', 'jenis_pegawai' => 'Guru', 'status_kepegawaian' => 'PNS', 'pendidikan_terakhir' => 'S2', 'tanggal_bergabung' => '2020-01-01', 'status' => 'Aktif']);
        $komponen = KomponenGaji::create(['nama' => 'Gaji Pokok', 'tipe' => 'penghasilan', 'kategori' => 'Tetap']);
        $gaji = GajiPegawai::create(['pegawai_id' => $pegawai->id, 'periode_bulan' => 7, 'periode_tahun' => 2025, 'total_penghasilan' => 5000000, 'total_potongan' => 500000, 'gaji_bersih' => 4500000, 'status' => 'Dibayar', 'dibuat_oleh' => $authUser->id]);
        $detail = DetailGaji::create(['gaji_pegawai_id' => $gaji->id, 'komponen_gaji_id' => $komponen->id, 'nominal' => 3000000]);

        $response = $this->delete(route('admin.detail-gaji.destroy', $detail->id));

        $response->assertRedirect(route('admin.detail-gaji.index'));
        $this->assertDatabaseMissing('detail_gaji', ['id' => $detail->id]);
    }
}
