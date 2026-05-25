<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSekolahRequest;
use App\Http\Requests\UpdateSekolahRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $sekolah = Sekolah::first();
        if (! $sekolah) {
            return redirect()->route('admin.sekolah.create');
        }

        return view('admin.sekolah.index', compact('sekolah'));
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: Sekolah::query(),
            columns: ['npsn', 'nama_sekolah', 'jenjang', 'kota', 'provinsi', 'akreditasi'],
            searchable: ['nama_sekolah', 'npsn'],
        );
    }

    public function create()
    {
        return view('admin.sekolah.create');
    }

    public function store(StoreSekolahRequest $request)
    {
        $sekolah = Sekolah::create($request->validated());

        session()->flash('success', 'Data sekolah berhasil disimpan.');

        return redirect()->route('admin.sekolah.index');
    }

    public function show(Sekolah $sekolah)
    {
        return view('admin.sekolah.show', compact('sekolah'));
    }

    public function edit(Sekolah $sekolah)
    {
        return view('admin.sekolah.edit', compact('sekolah'));
    }

    public function update(UpdateSekolahRequest $request, Sekolah $sekolah)
    {
        $sekolah->update($request->validated());

        session()->flash('success', 'Data sekolah berhasil diperbarui.');

        return redirect()->route('admin.sekolah.index');
    }

    public function destroy(Sekolah $sekolah)
    {
        $sekolah->delete();

        session()->flash('success', 'Data sekolah berhasil dihapus.');

        return redirect()->route('admin.sekolah.index');
    }
}
