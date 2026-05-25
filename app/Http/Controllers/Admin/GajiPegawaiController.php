<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGajiPegawaiRequest;
use App\Http\Requests\UpdateGajiPegawaiRequest;
use App\Http\Traits\HasDataTable;
use App\Models\GajiPegawai;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class GajiPegawaiController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.gaji-pegawai.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: GajiPegawai::with(['pegawai', 'dibuatOleh'])->orderBy('id', 'desc'),
            columns: ['pegawai.nama_lengkap', 'periode_bulan', 'periode_tahun', 'total_penghasilan', 'total_potongan', 'gaji_bersih', 'status', 'tanggal_bayar'],
            searchable: ['pegawai.nama_lengkap'],
            sortMap: ['periode' => 'periode_bulan'],
        );
    }

    public function create()
    {
        $pegawai = Pegawai::all();

        return view('admin.gaji-pegawai.create', compact('pegawai'));
    }

    public function store(StoreGajiPegawaiRequest $request)
    {
        $data = $request->validated();
        $data['dibuat_oleh'] = auth()->id();
        $data['gaji_bersih'] = $data['total_penghasilan'] - $data['total_potongan'];

        GajiPegawai::create($data);

        session()->flash('success', 'Gaji pegawai berhasil ditambahkan.');

        return redirect()->route('admin.gaji-pegawai.index');
    }

    public function show(GajiPegawai $gajiPegawai)
    {
        $gajiPegawai->load(['pegawai', 'detail.komponenGaji', 'dibuatOleh']);

        return view('admin.gaji-pegawai.show', compact('gajiPegawai'));
    }

    public function edit(GajiPegawai $gajiPegawai)
    {
        $pegawai = Pegawai::all();

        return view('admin.gaji-pegawai.edit', compact('gajiPegawai', 'pegawai'));
    }

    public function update(UpdateGajiPegawaiRequest $request, GajiPegawai $gajiPegawai)
    {
        $data = $request->validated();
        $data['gaji_bersih'] = $data['total_penghasilan'] - $data['total_potongan'];

        $gajiPegawai->update($data);

        session()->flash('success', 'Gaji pegawai berhasil diperbarui.');

        return redirect()->route('admin.gaji-pegawai.index');
    }

    public function destroy(GajiPegawai $gajiPegawai)
    {
        $gajiPegawai->delete();

        session()->flash('success', 'Gaji pegawai berhasil dihapus.');

        return redirect()->route('admin.gaji-pegawai.index');
    }
}
