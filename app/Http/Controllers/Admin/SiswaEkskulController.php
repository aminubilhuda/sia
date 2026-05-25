<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSiswaEkskulRequest;
use App\Http\Requests\UpdateSiswaEkskulRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Ekstrakurikuler;
use App\Models\Siswa;
use App\Models\SiswaEkskul;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class SiswaEkskulController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.siswa-ekskul.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: SiswaEkskul::with(['siswa', 'ekstrakurikuler', 'tahunPelajaran'])->orderBy('id', 'desc'),
            columns: ['siswa.nama_lengkap', 'ekstrakurikuler.nama', 'tahunPelajaran.nama', 'semester', 'nilai', 'deskripsi'],
            searchable: ['siswa.nama_lengkap', 'ekstrakurikuler.nama'],
        );
    }

    public function create()
    {
        $siswa = Siswa::all();
        $ekstrakurikuler = Ekstrakurikuler::all();
        $tahunPelajaran = TahunPelajaran::all();

        return view('admin.siswa-ekskul.create', compact('siswa', 'ekstrakurikuler', 'tahunPelajaran'));
    }

    public function store(StoreSiswaEkskulRequest $request)
    {
        SiswaEkskul::create($request->validated());

        session()->flash('success', 'Pendaftaran ekstrakurikuler berhasil ditambahkan.');

        return redirect()->route('admin.siswa-ekskul.index');
    }

    public function show(SiswaEkskul $siswaEkskul)
    {
        $siswaEkskul->load(['siswa', 'ekstrakurikuler', 'tahunPelajaran']);

        return view('admin.siswa-ekskul.show', compact('siswaEkskul'));
    }

    public function edit(SiswaEkskul $siswaEkskul)
    {
        $siswa = Siswa::all();
        $ekstrakurikuler = Ekstrakurikuler::all();
        $tahunPelajaran = TahunPelajaran::all();

        return view('admin.siswa-ekskul.edit', compact('siswaEkskul', 'siswa', 'ekstrakurikuler', 'tahunPelajaran'));
    }

    public function update(UpdateSiswaEkskulRequest $request, SiswaEkskul $siswaEkskul)
    {
        $siswaEkskul->update($request->validated());

        session()->flash('success', 'Pendaftaran ekstrakurikuler berhasil diperbarui.');

        return redirect()->route('admin.siswa-ekskul.index');
    }

    public function destroy(SiswaEkskul $siswaEkskul)
    {
        $siswaEkskul->delete();

        session()->flash('success', 'Pendaftaran ekstrakurikuler berhasil dihapus.');

        return redirect()->route('admin.siswa-ekskul.index');
    }
}
