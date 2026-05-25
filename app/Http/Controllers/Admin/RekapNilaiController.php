<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRekapNilaiRequest;
use App\Http\Requests\UpdateRekapNilaiRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\RekapNilai;
use App\Models\Siswa;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class RekapNilaiController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.rekap-nilai.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: RekapNilai::with(['siswa', 'mataPelajaran', 'kelas', 'tahunPelajaran'])->orderBy('id', 'desc'),
            columns: ['siswa.nama_lengkap', 'mataPelajaran.nama', 'kelas.nama_kelas', 'tahunPelajaran.nama', 'semester', 'nilai_pengetahuan', 'nilai_keterampilan', 'nilai_akhir', 'predikat', 'tuntas'],
            searchable: ['siswa.nama_lengkap', 'mataPelajaran.nama'],
            sortMap: ['mata_pelajaran.nama' => 'mataPelajaran.nama'],
        );
    }

    public function create()
    {
        $siswa = Siswa::all();
        $mataPelajarans = MataPelajaran::all();
        $kelas = Kelas::all();
        $tahunPelajarans = TahunPelajaran::all();

        return view('admin.rekap-nilai.create', compact('siswa', 'mataPelajarans', 'kelas', 'tahunPelajarans'));
    }

    public function store(StoreRekapNilaiRequest $request)
    {
        RekapNilai::create($request->validated());

        session()->flash('success', 'Rekap nilai berhasil ditambahkan.');

        return redirect()->route('admin.rekap-nilai.index');
    }

    public function show(RekapNilai $rekapNilai)
    {
        $rekapNilai->load(['siswa', 'mataPelajaran', 'kelas', 'tahunPelajaran']);

        return view('admin.rekap-nilai.show', compact('rekapNilai'));
    }

    public function edit(RekapNilai $rekapNilai)
    {
        $siswa = Siswa::all();
        $mataPelajarans = MataPelajaran::all();
        $kelas = Kelas::all();
        $tahunPelajarans = TahunPelajaran::all();

        return view('admin.rekap-nilai.edit', compact('rekapNilai', 'siswa', 'mataPelajarans', 'kelas', 'tahunPelajarans'));
    }

    public function update(UpdateRekapNilaiRequest $request, RekapNilai $rekapNilai)
    {
        $rekapNilai->update($request->validated());

        session()->flash('success', 'Rekap nilai berhasil diperbarui.');

        return redirect()->route('admin.rekap-nilai.index');
    }

    public function destroy(RekapNilai $rekapNilai)
    {
        $rekapNilai->delete();

        session()->flash('success', 'Rekap nilai berhasil dihapus.');

        return redirect()->route('admin.rekap-nilai.index');
    }
}
