<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTahunPelajaranRequest;
use App\Http\Requests\UpdateTahunPelajaranRequest;
use App\Http\Traits\HasDataTable;
use App\Jobs\SyncAllJob;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class TahunPelajaranController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.tahun-pelajaran.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: TahunPelajaran::query()->orderBy('id', 'desc'),
            columns: ['nama', 'tanggal_mulai', 'tanggal_selesai', 'is_aktif', 'semester_aktif'],
            searchable: ['nama'],
        );
    }

    public function create()
    {
        return view('admin.tahun-pelajaran.create');
    }

    public function store(StoreTahunPelajaranRequest $request)
    {
        if ($request->boolean('is_aktif')) {
            TahunPelajaran::where('is_aktif', true)->update(['is_aktif' => false]);
        }

        TahunPelajaran::create($request->validated());

        session()->flash('success', 'Tahun pelajaran berhasil ditambahkan.');

        return redirect()->route('admin.tahun-pelajaran.index');
    }

    public function show(TahunPelajaran $tahunPelajaran)
    {
        return view('admin.tahun-pelajaran.show', compact('tahunPelajaran'));
    }

    public function edit(TahunPelajaran $tahunPelajaran)
    {
        return view('admin.tahun-pelajaran.edit', compact('tahunPelajaran'));
    }

    public function update(UpdateTahunPelajaranRequest $request, TahunPelajaran $tahunPelajaran)
    {
        if ($request->boolean('is_aktif')) {
            TahunPelajaran::where('id', '!=', $tahunPelajaran->id)->where('is_aktif', true)->update(['is_aktif' => false]);
        }

        $tahunPelajaran->update($request->validated());

        session()->flash('success', 'Tahun pelajaran berhasil diperbarui.');

        return redirect()->route('admin.tahun-pelajaran.index');
    }

    public function rollover(Request $request)
    {
        TahunPelajaran::where('is_aktif', true)->update(['is_aktif' => false]);

        SyncAllJob::dispatch()->onQueue('dapodik');

        session()->flash('success', 'Tahun ajaran sebelumnya dinonaktifkan. Sinkronisasi Dapodik sedang diproses untuk tahun baru.');

        return redirect()->route('admin.dapodik.index');
    }

    public function destroy(TahunPelajaran $tahunPelajaran)
    {
        $tahunPelajaran->delete();

        session()->flash('success', 'Tahun pelajaran berhasil dihapus.');

        return redirect()->route('admin.tahun-pelajaran.index');
    }
}
