<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRaporRequest;
use App\Http\Requests\UpdateRaporRequest;
use App\Http\Traits\HasDataTable;
use App\Models\AbsensiSiswa;
use App\Models\Kelas;
use App\Models\Rapor;
use App\Models\RekapNilai;
use App\Models\Siswa;
use App\Models\SiswaEkskul;
use App\Models\TahunPelajaran;
use App\Models\TemplateRapor;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.rapor.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: Rapor::with(['siswa', 'kelas', 'tahunPelajaran', 'templateRapor'])->orderBy('id', 'desc'),
            columns: ['siswa.nama_lengkap', 'kelas.nama_kelas', 'tahunPelajaran.nama', 'templateRapor.nama', 'semester', 'status'],
            searchable: ['siswa.nama_lengkap'],
            sortMap: [
                'tahun_pelajaran.nama' => 'tahunPelajaran.nama',
                'template_rapor.nama' => 'templateRapor.nama',
            ],
        );
    }

    public function create()
    {
        $siswa = Siswa::all();
        $kelas = Kelas::all();
        $tahunPelajarans = TahunPelajaran::all();
        $templateRapor = TemplateRapor::with('kurikulum')->get();

        return view('admin.rapor.create', compact('siswa', 'kelas', 'tahunPelajarans', 'templateRapor'));
    }

    public function store(StoreRaporRequest $request)
    {
        $data = $request->validated();

        $absensi = AbsensiSiswa::where('siswa_id', $data['siswa_id'])
            ->where('tahun_pelajaran_id', $data['tahun_pelajaran_id'])
            ->get();

        $data['total_kehadiran_hadir'] = $absensi->where('status', 'Hadir')->count();
        $data['total_kehadiran_sakit'] = $absensi->where('status', 'Sakit')->count();
        $data['total_kehadiran_izin'] = $absensi->where('status', 'Izin')->count();
        $data['total_kehadiran_alpa'] = $absensi->where('status', 'Alpa')->count();
        $data['total_hari_efektif'] = $absensi->count();

        $ekskulData = SiswaEkskul::with('ekstrakurikuler')
            ->where('siswa_id', $data['siswa_id'])
            ->where('tahun_pelajaran_id', $data['tahun_pelajaran_id'])
            ->get()
            ->map(fn ($item) => [
                'nama' => $item->ekstrakurikuler?->nama,
                'nilai' => $item->nilai,
                'deskripsi' => $item->deskripsi,
            ])
            ->toArray();

        $data['ekstra_kurikuler'] = $ekskulData;
        $data['status'] = 'Draft';

        Rapor::create($data);

        session()->flash('success', 'Rapor berhasil ditambahkan.');

        return redirect()->route('admin.rapor.index');
    }

    public function show(Rapor $rapor)
    {
        $rapor->load(['siswa', 'kelas', 'templateRapor.kurikulum']);

        return view('admin.rapor.show', compact('rapor'));
    }

    public function edit(Rapor $rapor)
    {
        $siswa = Siswa::all();
        $kelas = Kelas::all();
        $tahunPelajarans = TahunPelajaran::all();
        $templateRapor = TemplateRapor::with('kurikulum')->get();

        return view('admin.rapor.edit', compact('rapor', 'siswa', 'kelas', 'tahunPelajarans', 'templateRapor'));
    }

    public function update(UpdateRaporRequest $request, Rapor $rapor)
    {
        $rapor->update($request->validated());

        session()->flash('success', 'Rapor berhasil diperbarui.');

        return redirect()->route('admin.rapor.index');
    }

    public function destroy(Rapor $rapor)
    {
        $rapor->delete();

        session()->flash('success', 'Rapor berhasil dihapus.');

        return redirect()->route('admin.rapor.index');
    }

    public function publish(Rapor $rapor, RaporPdfService $pdfService)
    {
        $rapor->load(['siswa', 'kelas', 'templateRapor.kurikulum']);

        $absensi = AbsensiSiswa::where('siswa_id', $rapor->siswa_id)
            ->where('tahun_pelajaran_id', $rapor->tahun_pelajaran_id)
            ->get();

        $rapor->total_kehadiran_hadir = $absensi->where('status', 'Hadir')->count();
        $rapor->total_kehadiran_sakit = $absensi->where('status', 'Sakit')->count();
        $rapor->total_kehadiran_izin = $absensi->where('status', 'Izin')->count();
        $rapor->total_kehadiran_alpa = $absensi->where('status', 'Alpa')->count();
        $rapor->total_hari_efektif = $absensi->count();

        $ekskulData = SiswaEkskul::with('ekstrakurikuler')
            ->where('siswa_id', $rapor->siswa_id)
            ->where('tahun_pelajaran_id', $rapor->tahun_pelajaran_id)
            ->get()
            ->map(fn ($item) => [
                'nama' => $item->ekstrakurikuler?->nama,
                'nilai' => $item->nilai,
                'deskripsi' => $item->deskripsi,
            ])
            ->toArray();

        $rapor->ekstra_kurikuler = $ekskulData;

        $path = $pdfService->generate($rapor);

        $rapor->file_path = $path;
        $rapor->status = 'Terbit';
        $rapor->diterbitkan_oleh = auth()->id();
        $rapor->diterbitkan_at = now();
        $rapor->save();

        session()->flash('success', 'Rapor berhasil diterbitkan.');

        return redirect()->route('admin.rapor.index');
    }

    public function preview(Rapor $rapor)
    {
        $rapor->load(['siswa.orangTua', 'kelas', 'templateRapor.kurikulum']);

        $rekapNilai = RekapNilai::with('mataPelajaran')
            ->where('siswa_id', $rapor->siswa_id)
            ->where('tahun_pelajaran_id', $rapor->tahun_pelajaran_id)
            ->where('semester', $rapor->semester)
            ->get();

        return view('admin.rapor.preview', compact('rapor', 'rekapNilai'));
    }
}
