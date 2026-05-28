<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMataPelajaranRequest;
use App\Http\Requests\UpdateMataPelajaranRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Jurusan;
use App\Models\Kurikulum;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.mata-pelajaran.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: MataPelajaran::with(['kurikulum'])->orderBy('id', 'desc'),
            columns: ['kode', 'nama', 'kurikulum.nama', 'kelompok', 'tingkat', 'jam_per_minggu', 'kkm', 'is_active'],
            searchable: ['kode', 'nama'],
            sortMap: ['kkm_cp' => 'kkm'],
        );
    }

    public function create()
    {
        $kurikulums = Kurikulum::all();
        $jurusans = Jurusan::all();

        return view('admin.mata-pelajaran.create', compact('kurikulums', 'jurusans'));
    }

    public function store(StoreMataPelajaranRequest $request)
    {
        MataPelajaran::create($request->validated());

        session()->flash('success', 'Mata pelajaran berhasil ditambahkan.');

        return redirect()->route('admin.mata-pelajaran.index');
    }

    public function show(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->load('kurikulum');

        return view('admin.mata-pelajaran.show', compact('mataPelajaran'));
    }

    public function edit(MataPelajaran $mataPelajaran)
    {
        $kurikulums = Kurikulum::all();
        $jurusans = Jurusan::all();

        return view('admin.mata-pelajaran.edit', compact('mataPelajaran', 'kurikulums', 'jurusans'));
    }

    public function update(UpdateMataPelajaranRequest $request, MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->update($request->validated());

        session()->flash('success', 'Mata pelajaran berhasil diperbarui.');

        return redirect()->route('admin.mata-pelajaran.index');
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->delete();

        session()->flash('success', 'Mata pelajaran berhasil dihapus.');

        return redirect()->route('admin.mata-pelajaran.index');
    }
}
