<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAbsensiSiswaRequest;
use App\Http\Requests\UpdateAbsensiSiswaRequest;
use App\Http\Traits\HasDataTable;
use App\Models\AbsensiSiswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class AbsensiSiswaController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.absensi-siswa.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: AbsensiSiswa::with(['siswa', 'kelas', 'mataPelajaran', 'tahunPelajaran'])->orderBy('id', 'desc'),
            columns: ['siswa.nama_lengkap', 'kelas.nama_kelas', 'mataPelajaran.nama', 'tahunPelajaran.nama', 'tanggal', 'jam_ke', 'status'],
            searchable: ['siswa.nama_lengkap'],
        );
    }

    public function create()
    {
        $siswa = Siswa::all();
        $kelas = Kelas::all();
        $mataPelajarans = MataPelajaran::all();
        $tahunPelajarans = TahunPelajaran::all();

        return view('admin.absensi-siswa.create', compact('siswa', 'kelas', 'mataPelajarans', 'tahunPelajarans'));
    }

    public function store(StoreAbsensiSiswaRequest $request)
    {
        $data = $request->validated();
        $data['dicatat_oleh'] = auth()->id();

        AbsensiSiswa::create($data);

        session()->flash('success', 'Absensi siswa berhasil ditambahkan.');

        return redirect()->route('admin.absensi-siswa.index');
    }

    public function show(AbsensiSiswa $absensiSiswa)
    {
        $absensiSiswa->load(['siswa', 'kelas', 'mataPelajaran', 'tahunPelajaran']);

        return view('admin.absensi-siswa.show', compact('absensiSiswa'));
    }

    public function edit(AbsensiSiswa $absensiSiswa)
    {
        $siswa = Siswa::all();
        $kelas = Kelas::all();
        $mataPelajarans = MataPelajaran::all();
        $tahunPelajarans = TahunPelajaran::all();

        return view('admin.absensi-siswa.edit', compact('absensiSiswa', 'siswa', 'kelas', 'mataPelajarans', 'tahunPelajarans'));
    }

    public function update(UpdateAbsensiSiswaRequest $request, AbsensiSiswa $absensiSiswa)
    {
        $absensiSiswa->update($request->validated());

        session()->flash('success', 'Absensi siswa berhasil diperbarui.');

        return redirect()->route('admin.absensi-siswa.index');
    }

    public function destroy(AbsensiSiswa $absensiSiswa)
    {
        $absensiSiswa->delete();

        session()->flash('success', 'Absensi siswa berhasil dihapus.');

        return redirect()->route('admin.absensi-siswa.index');
    }
}
