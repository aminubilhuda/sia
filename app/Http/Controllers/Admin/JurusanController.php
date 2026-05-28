<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJurusanRequest;
use App\Http\Requests\UpdateJurusanRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.jurusan.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: Jurusan::orderBy('kode', 'asc'),
            columns: ['kode', 'nama', 'deskripsi', 'is_active'],
            searchable: ['kode', 'nama'],
            sortMap: ['kode' => 'kode', 'nama' => 'nama'],
        );
    }

    public function create()
    {
        return view('admin.jurusan.create');
    }

    public function store(StoreJurusanRequest $request)
    {
        Jurusan::create($request->validated());

        session()->flash('success', 'Jurusan berhasil ditambahkan.');

        return redirect()->route('admin.jurusan.index');
    }

    public function show(Jurusan $jurusan)
    {
        return view('admin.jurusan.show', compact('jurusan'));
    }

    public function edit(Jurusan $jurusan)
    {
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function update(UpdateJurusanRequest $request, Jurusan $jurusan)
    {
        $jurusan->update($request->validated());

        session()->flash('success', 'Jurusan berhasil diperbarui.');

        return redirect()->route('admin.jurusan.index');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();

        session()->flash('success', 'Jurusan berhasil dihapus.');

        return redirect()->route('admin.jurusan.index');
    }
}
