<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAbsensiPegawaiRequest;
use App\Http\Requests\UpdateAbsensiPegawaiRequest;
use App\Http\Traits\HasDataTable;
use App\Models\AbsensiPegawai;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class AbsensiPegawaiController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.absensi-pegawai.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: AbsensiPegawai::with(['pegawai'])->orderBy('id', 'desc'),
            columns: ['pegawai.nama_lengkap', 'tanggal', 'jam_masuk', 'jam_keluar', 'status', 'keterlambatan_menit', 'sumber'],
            searchable: ['pegawai.nama_lengkap'],
            sortMap: ['keterlambatan' => 'keterlambatan_menit'],
        );
    }

    public function create()
    {
        $pegawai = Pegawai::all();

        return view('admin.absensi-pegawai.create', compact('pegawai'));
    }

    public function store(StoreAbsensiPegawaiRequest $request)
    {
        $data = $request->validated();
        $data['sumber'] = 'manual';
        $data['dicatat_oleh'] = auth()->id();

        AbsensiPegawai::create($data);

        session()->flash('success', 'Absensi pegawai berhasil ditambahkan.');

        return redirect()->route('admin.absensi-pegawai.index');
    }

    public function show(AbsensiPegawai $absensiPegawai)
    {
        $absensiPegawai->load(['pegawai']);

        return view('admin.absensi-pegawai.show', compact('absensiPegawai'));
    }

    public function edit(AbsensiPegawai $absensiPegawai)
    {
        $pegawai = Pegawai::all();

        return view('admin.absensi-pegawai.edit', compact('absensiPegawai', 'pegawai'));
    }

    public function update(UpdateAbsensiPegawaiRequest $request, AbsensiPegawai $absensiPegawai)
    {
        $absensiPegawai->update($request->validated());

        session()->flash('success', 'Absensi pegawai berhasil diperbarui.');

        return redirect()->route('admin.absensi-pegawai.index');
    }

    public function destroy(AbsensiPegawai $absensiPegawai)
    {
        $absensiPegawai->delete();

        session()->flash('success', 'Absensi pegawai berhasil dihapus.');

        return redirect()->route('admin.absensi-pegawai.index');
    }
}
