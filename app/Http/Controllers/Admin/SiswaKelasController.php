<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\HasDataTable;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class SiswaKelasController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $tahunPelajaran = TahunPelajaran::where('is_aktif', true)->first();
        $kelasList = Kelas::with('waliKelas')
            ->where('tahun_pelajaran_id', $tahunPelajaran?->id)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.siswa-kelas.index', compact('tahunPelajaran', 'kelasList'));
    }

    public function api(Request $request)
    {
        $query = SiswaKelas::with(['siswa', 'kelas', 'tahunPelajaran'])
            ->orderBy(
                Kelas::select('nama_kelas')->whereColumn('kelas.id', 'siswa_kelas.kelas_id')->take(1)
            )
            ->orderBy(
                Siswa::select('nama_lengkap')->whereColumn('siswa.id', 'siswa_kelas.siswa_id')->take(1)
            );

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        return $this->dataTable(
            request: $request,
            query: $query,
            columns: [
                'kelas.nama_kelas', 'siswa.nama_lengkap', 'siswa.nisn',
                'nomor_absen', 'semester', 'status', 'tanggal_masuk_kelas',
            ],
            searchable: ['siswa.nama_lengkap', 'siswa.nisn', 'kelas.nama_kelas'],
            mapRow: fn ($item) => [
                'id' => $item->id,
                'kelas_nama' => $item->kelas?->nama_kelas,
                'siswa_nama' => $item->siswa?->nama_lengkap,
                'siswa_nisn' => $item->siswa?->nisn,
                'nomor_absen' => $item->nomor_absen,
                'semester' => $item->semester,
                'status' => $item->status,
                'tanggal_masuk_kelas' => $item->tanggal_masuk_kelas?->format('d M Y'),
            ],
            sortMap: [
                'kelas_nama' => 'kelas.nama_kelas',
                'siswa_nisn' => 'siswa.nisn',
                'siswa_nama' => 'siswa.nama_lengkap',
                'nomor_absen' => 'nomor_absen',
                'semester' => 'semester',
                'status' => 'status',
                'tanggal_masuk_kelas' => 'tanggal_masuk_kelas',
            ],
        );
    }

    public function show(SiswaKelas $siswaKelas)
    {
        $siswaKelas->load(['siswa', 'kelas', 'tahunPelajaran']);

        return view('admin.siswa-kelas.show', compact('siswaKelas'));
    }

    public function destroy(SiswaKelas $siswaKelas)
    {
        $siswaKelas->delete();

        session()->flash('success', 'Anggota kelas berhasil dihapus.');

        return redirect()->route('admin.siswa-kelas.index');
    }
}
