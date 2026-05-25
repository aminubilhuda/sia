<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJadwalPelajaranRequest;
use App\Http\Requests\UpdateJadwalPelajaranRequest;
use App\Http\Traits\HasDataTable;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pegawai;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class JadwalPelajaranController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.jadwal-pelajaran.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: JadwalPelajaran::with(['kelas', 'mataPelajaran', 'pegawai', 'tahunPelajaran'])->orderBy('id', 'desc'),
            columns: ['kelas.nama_kelas', 'mataPelajaran.nama', 'pegawai.nama_lengkap', 'tahunPelajaran.nama', 'semester', 'hari', 'jam_ke_mulai', 'jam_ke_selesai', 'ruangan'],
            searchable: ['kelas.nama_kelas', 'mataPelajaran.nama', 'pegawai.nama_lengkap'],
            sortMap: [
                'mata_pelajaran.nama' => 'mataPelajaran.nama',
                'jam' => 'jam_ke_mulai',
            ],
        );
    }

    public function create()
    {
        $kelas = Kelas::all();
        $mataPelajaran = MataPelajaran::all();
        $pegawai = Pegawai::all();
        $tahunPelajaran = TahunPelajaran::all();

        return view('admin.jadwal-pelajaran.create', compact('kelas', 'mataPelajaran', 'pegawai', 'tahunPelajaran'));
    }

    public function store(StoreJadwalPelajaranRequest $request)
    {
        JadwalPelajaran::create($request->validated());

        session()->flash('success', 'Jadwal pelajaran berhasil ditambahkan.');

        return redirect()->route('admin.jadwal-pelajaran.index');
    }

    public function show(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->load(['kelas', 'mataPelajaran', 'pegawai', 'tahunPelajaran']);

        return view('admin.jadwal-pelajaran.show', compact('jadwalPelajaran'));
    }

    public function edit(JadwalPelajaran $jadwalPelajaran)
    {
        $kelas = Kelas::all();
        $mataPelajaran = MataPelajaran::all();
        $pegawai = Pegawai::all();
        $tahunPelajaran = TahunPelajaran::all();

        return view('admin.jadwal-pelajaran.edit', compact('jadwalPelajaran', 'kelas', 'mataPelajaran', 'pegawai', 'tahunPelajaran'));
    }

    public function update(UpdateJadwalPelajaranRequest $request, JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->update($request->validated());

        session()->flash('success', 'Jadwal pelajaran berhasil diperbarui.');

        return redirect()->route('admin.jadwal-pelajaran.index');
    }

    public function destroy(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->delete();

        session()->flash('success', 'Jadwal pelajaran berhasil dihapus.');

        return redirect()->route('admin.jadwal-pelajaran.index');
    }
}
