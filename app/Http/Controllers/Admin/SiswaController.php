<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Http\Traits\HasDataTable;
use App\Imports\SiswaImport;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.siswa.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: Siswa::query()->orderBy('nama_lengkap', 'asc'),
            columns: ['nisn', 'nis', 'nama_lengkap', 'nama_panggilan', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'telepon', 'asal_sekolah', 'status'],
            searchable: ['nisn', 'nama_lengkap', 'nis'],
        );
    }

    public function create()
    {
        $kelas = Kelas::with('tahunPelajaran')->get();

        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(StoreSiswaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto/siswa', 'public');
        }

        Siswa::create($data);

        session()->flash('success', 'Siswa berhasil ditambahkan.');

        return redirect()->route('admin.siswa.index');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load(['orangTua', 'siswaKelas.kelas']);

        return view('admin.siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::with('tahunPelajaran')->get();

        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(UpdateSiswaRequest $request, Siswa $siswa)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }

            $data['foto'] = $request->file('foto')->store('foto/siswa', 'public');
        }

        $siswa->update($data);

        session()->flash('success', 'Siswa berhasil diperbarui.');

        return redirect()->route('admin.siswa.index');
    }

    public function import()
    {
        return view('admin.siswa.import');
    }

    public function importStore()
    {
        request()->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        $import = new SiswaImport;
        Excel::import($import, request()->file('file'));

        $errors = [];
        foreach ($import->failures() as $failure) {
            $errors[] = 'Baris '.$failure->row().': '.implode(', ', $failure->errors());
        }

        if (! empty($errors)) {
            session()->flash('import_errors', $errors);
        }

        session()->flash('success', 'Import data siswa berhasil.');

        return redirect()->route('admin.siswa.index');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();

        session()->flash('success', 'Siswa berhasil dihapus.');

        return redirect()->route('admin.siswa.index');
    }
}
