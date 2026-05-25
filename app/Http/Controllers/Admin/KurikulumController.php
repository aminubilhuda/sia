<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKurikulumRequest;
use App\Http\Requests\UpdateKurikulumRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Kurikulum;
use Illuminate\Http\Request;

class KurikulumController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.kurikulum.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: Kurikulum::query()->orderBy('id', 'desc'),
            columns: ['nama', 'kode', 'tipe_penilaian', 'tipe_rapor', 'is_active'],
            searchable: ['nama', 'kode'],
        );
    }

    public function create()
    {
        return view('admin.kurikulum.create');
    }

    public function store(StoreKurikulumRequest $request)
    {
        $data = $request->validated();
        $data['komponen_nilai'] = $data['komponen_nilai'] ?? [];
        $data['bobot_nilai'] = $data['bobot_nilai'] ?? [];
        Kurikulum::create($data);

        session()->flash('success', 'Kurikulum berhasil ditambahkan.');

        return redirect()->route('admin.kurikulum.index');
    }

    public function show(Kurikulum $kurikulum)
    {
        return view('admin.kurikulum.show', compact('kurikulum'));
    }

    public function edit(Kurikulum $kurikulum)
    {
        return view('admin.kurikulum.edit', compact('kurikulum'));
    }

    public function update(UpdateKurikulumRequest $request, Kurikulum $kurikulum)
    {
        $data = $request->validated();
        $data['komponen_nilai'] = $data['komponen_nilai'] ?? $kurikulum->komponen_nilai;
        $data['bobot_nilai'] = $data['bobot_nilai'] ?? $kurikulum->bobot_nilai;
        $kurikulum->update($data);

        session()->flash('success', 'Kurikulum berhasil diperbarui.');

        return redirect()->route('admin.kurikulum.index');
    }

    public function destroy(Kurikulum $kurikulum)
    {
        $kurikulum->delete();

        session()->flash('success', 'Kurikulum berhasil dihapus.');

        return redirect()->route('admin.kurikulum.index');
    }
}
