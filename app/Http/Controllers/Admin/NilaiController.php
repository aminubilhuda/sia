<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNilaiRequest;
use App\Http\Requests\UpdateNilaiRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.nilai.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: Nilai::with(['siswa', 'mataPelajaran', 'kelas', 'tahunPelajaran'])->orderBy('id', 'desc'),
            columns: ['siswa.nama_lengkap', 'mataPelajaran.nama', 'kelas.nama_kelas', 'tahunPelajaran.nama', 'semester', 'komponen', 'nilai', 'bobot'],
            searchable: ['siswa.nama_lengkap'],
        );
    }

    public function create()
    {
        $siswa = Siswa::all();
        $mataPelajarans = MataPelajaran::all();
        $kelas = Kelas::all();
        $tahunPelajarans = TahunPelajaran::all();

        return view('admin.nilai.create', compact('siswa', 'mataPelajarans', 'kelas', 'tahunPelajarans'));
    }

    public function store(StoreNilaiRequest $request)
    {
        $data = $request->validated();
        $data['input_oleh'] = auth()->id();

        Nilai::create($data);

        session()->flash('success', 'Nilai berhasil ditambahkan.');

        return redirect()->route('admin.nilai.index');
    }

    public function show(Nilai $nilai)
    {
        $nilai->load(['siswa', 'mataPelajaran', 'kelas', 'tahunPelajaran']);

        return view('admin.nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        $siswa = Siswa::all();
        $mataPelajarans = MataPelajaran::all();
        $kelas = Kelas::all();
        $tahunPelajarans = TahunPelajaran::all();

        return view('admin.nilai.edit', compact('nilai', 'siswa', 'mataPelajarans', 'kelas', 'tahunPelajarans'));
    }

    public function update(UpdateNilaiRequest $request, Nilai $nilai)
    {
        $nilai->update($request->validated());

        session()->flash('success', 'Nilai berhasil diperbarui.');

        return redirect()->route('admin.nilai.index');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();

        session()->flash('success', 'Nilai berhasil dihapus.');

        return redirect()->route('admin.nilai.index');
    }
}
