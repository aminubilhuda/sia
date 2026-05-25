<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTarifSppRequest;
use App\Http\Requests\UpdateTarifSppRequest;
use App\Http\Traits\HasDataTable;
use App\Models\TahunPelajaran;
use App\Models\TarifSpp;
use Illuminate\Http\Request;

class TarifSppController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.tarif-spp.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: TarifSpp::with(['tahunPelajaran'])->orderBy('id', 'desc'),
            columns: ['tahunPelajaran.nama', 'tingkat', 'nama_tarif', 'nominal', 'keterangan'],
            searchable: ['nama_tarif'],
            sortMap: ['tahun_pelajaran.nama' => 'tahunPelajaran.nama'],
        );
    }

    public function create()
    {
        $tahunPelajarans = TahunPelajaran::all();

        return view('admin.tarif-spp.create', compact('tahunPelajarans'));
    }

    public function store(StoreTarifSppRequest $request)
    {
        TarifSpp::create($request->validated());

        session()->flash('success', 'Tarif SPP berhasil ditambahkan.');

        return redirect()->route('admin.tarif-spp.index');
    }

    public function show(TarifSpp $tarifSpp)
    {
        $tarifSpp->load(['tahunPelajaran']);

        return view('admin.tarif-spp.show', compact('tarifSpp'));
    }

    public function edit(TarifSpp $tarifSpp)
    {
        $tahunPelajarans = TahunPelajaran::all();

        return view('admin.tarif-spp.edit', compact('tarifSpp', 'tahunPelajarans'));
    }

    public function update(UpdateTarifSppRequest $request, TarifSpp $tarifSpp)
    {
        $tarifSpp->update($request->validated());

        session()->flash('success', 'Tarif SPP berhasil diperbarui.');

        return redirect()->route('admin.tarif-spp.index');
    }

    public function destroy(TarifSpp $tarifSpp)
    {
        $tarifSpp->delete();

        session()->flash('success', 'Tarif SPP berhasil dihapus.');

        return redirect()->route('admin.tarif-spp.index');
    }
}
