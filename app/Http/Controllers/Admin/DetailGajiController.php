<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDetailGajiRequest;
use App\Http\Requests\UpdateDetailGajiRequest;
use App\Http\Traits\HasDataTable;
use App\Models\DetailGaji;
use App\Models\GajiPegawai;
use App\Models\KomponenGaji;
use Illuminate\Http\Request;

class DetailGajiController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.detail-gaji.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: DetailGaji::with(['gajiPegawai.pegawai', 'komponenGaji'])->orderBy('id', 'desc'),
            columns: ['gajiPegawai.pegawai.nama_lengkap', 'gajiPegawai.periode_bulan', 'gajiPegawai.periode_tahun', 'komponenGaji.nama', 'nominal', 'keterangan'],
            searchable: ['gajiPegawai.pegawai.nama_lengkap', 'komponenGaji.nama'],
            sortMap: [
                'komponen_gaji.nama' => 'komponenGaji.nama',
                'gaji_pegawai' => 'gaji_pegawai_id',
            ],
        );
    }

    public function create()
    {
        $gajiPegawai = GajiPegawai::all();
        $komponenGaji = KomponenGaji::all();

        return view('admin.detail-gaji.create', compact('gajiPegawai', 'komponenGaji'));
    }

    public function store(StoreDetailGajiRequest $request)
    {
        DetailGaji::create($request->validated());

        session()->flash('success', 'Detail gaji berhasil ditambahkan.');

        return redirect()->route('admin.detail-gaji.index');
    }

    public function show(DetailGaji $detailGaji)
    {
        $detailGaji->load(['gajiPegawai.pegawai', 'komponenGaji']);

        return view('admin.detail-gaji.show', compact('detailGaji'));
    }

    public function edit(DetailGaji $detailGaji)
    {
        $gajiPegawai = GajiPegawai::all();
        $komponenGaji = KomponenGaji::all();

        return view('admin.detail-gaji.edit', compact('detailGaji', 'gajiPegawai', 'komponenGaji'));
    }

    public function update(UpdateDetailGajiRequest $request, DetailGaji $detailGaji)
    {
        $detailGaji->update($request->validated());

        session()->flash('success', 'Detail gaji berhasil diperbarui.');

        return redirect()->route('admin.detail-gaji.index');
    }

    public function destroy(DetailGaji $detailGaji)
    {
        $detailGaji->delete();

        session()->flash('success', 'Detail gaji berhasil dihapus.');

        return redirect()->route('admin.detail-gaji.index');
    }
}
