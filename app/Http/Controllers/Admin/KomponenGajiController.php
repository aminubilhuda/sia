<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKomponenGajiRequest;
use App\Http\Requests\UpdateKomponenGajiRequest;
use App\Http\Traits\HasDataTable;
use App\Models\KomponenGaji;
use Illuminate\Http\Request;

class KomponenGajiController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.komponen-gaji.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: KomponenGaji::query()->orderBy('id', 'desc'),
            columns: ['nama', 'tipe', 'kategori', 'formula', 'is_active'],
            searchable: ['nama'],
        );
    }

    public function create()
    {
        return view('admin.komponen-gaji.create');
    }

    public function store(StoreKomponenGajiRequest $request)
    {
        KomponenGaji::create($request->validated());

        session()->flash('success', 'Komponen gaji berhasil ditambahkan.');

        return redirect()->route('admin.komponen-gaji.index');
    }

    public function show(KomponenGaji $komponenGaji)
    {
        return view('admin.komponen-gaji.show', compact('komponenGaji'));
    }

    public function edit(KomponenGaji $komponenGaji)
    {
        return view('admin.komponen-gaji.edit', compact('komponenGaji'));
    }

    public function update(UpdateKomponenGajiRequest $request, KomponenGaji $komponenGaji)
    {
        $komponenGaji->update($request->validated());

        session()->flash('success', 'Komponen gaji berhasil diperbarui.');

        return redirect()->route('admin.komponen-gaji.index');
    }

    public function destroy(KomponenGaji $komponenGaji)
    {
        $komponenGaji->delete();

        session()->flash('success', 'Komponen gaji berhasil dihapus.');

        return redirect()->route('admin.komponen-gaji.index');
    }
}
