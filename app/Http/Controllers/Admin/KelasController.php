<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKelasRequest;
use App\Http\Requests\UpdateKelasRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Kelas;
use App\Models\Kurikulum;
use App\Models\Pegawai;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.kelas.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: Kelas::with(['tahunPelajaran', 'kurikulum', 'waliKelas'])->orderBy('nama_kelas', 'asc'),
            columns: ['nama_kelas', 'tingkat', 'jurusan', 'kapasitas'],
            searchable: ['nama_kelas', 'jurusan'],
            mapRow: function ($item) {
                return [
                    'id' => $item->id,
                    'nama_kelas' => $item->nama_kelas,
                    'tingkat' => $item->tingkat,
                    'jurusan' => $item->jurusan,
                    'wali_kelas_nama' => $item->waliKelas?->nama_lengkap,
                    'kurikulum_nama' => $item->kurikulum?->nama,
                    'tahun_pelajaran_nama' => $item->tahunPelajaran?->nama,
                    'kapasitas' => $item->kapasitas,
                ];
            },
            sortMap: [
                'nama_kelas' => 'nama_kelas',
                'tingkat' => 'tingkat',
                'jurusan' => 'jurusan',
                'kapasitas' => 'kapasitas',
            ],
        );
    }

    public function create()
    {
        $tahunPelajaran = TahunPelajaran::all();
        $kurikulum = Kurikulum::all();
        $pegawai = Pegawai::all();

        return view('admin.kelas.create', compact('tahunPelajaran', 'kurikulum', 'pegawai'));
    }

    public function store(StoreKelasRequest $request)
    {
        Kelas::create($request->validated());

        session()->flash('success', 'Kelas berhasil ditambahkan.');

        return redirect()->route('admin.kelas.index');
    }

    public function show(Kelas $kela)
    {
        $kelas = $kela->load(['tahunPelajaran', 'kurikulum', 'waliKelas']);

        return view('admin.kelas.show', compact('kelas'));
    }

    public function edit(Kelas $kela)
    {
        $kelas = $kela;
        $tahunPelajaran = TahunPelajaran::all();
        $kurikulum = Kurikulum::all();
        $pegawai = Pegawai::all();

        return view('admin.kelas.edit', compact('kelas', 'tahunPelajaran', 'kurikulum', 'pegawai'));
    }

    public function update(UpdateKelasRequest $request, Kelas $kela)
    {
        $kela->update($request->validated());

        session()->flash('success', 'Kelas berhasil diperbarui.');

        return redirect()->route('admin.kelas.index');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();

        session()->flash('success', 'Kelas berhasil dihapus.');

        return redirect()->route('admin.kelas.index');
    }
}
