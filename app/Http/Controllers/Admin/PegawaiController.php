<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePegawaiRequest;
use App\Http\Requests\UpdatePegawaiRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PegawaiController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.pegawai.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: Pegawai::query()->orderBy('nama_lengkap', 'asc'),
            columns: ['nip', 'nama_lengkap', 'jenis_kelamin', 'jabatan', 'jenis_pegawai', 'status_kepegawaian', 'telepon', 'status'],
            searchable: ['nip', 'nama_lengkap'],
            sortMap: ['nip_nuptk' => 'nip'],
        );
    }

    public function create()
    {
        return view('admin.pegawai.create');
    }

    public function store(StorePegawaiRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto/pegawai', 'public');
        }

        Pegawai::create($data);

        session()->flash('success', 'Pegawai berhasil ditambahkan.');

        return redirect()->route('admin.pegawai.index');
    }

    public function show(Pegawai $pegawai)
    {
        return view('admin.pegawai.show', compact('pegawai'));
    }

    public function edit(Pegawai $pegawai)
    {
        return view('admin.pegawai.edit', compact('pegawai'));
    }

    public function update(UpdatePegawaiRequest $request, Pegawai $pegawai)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($pegawai->foto) {
                Storage::disk('public')->delete($pegawai->foto);
            }

            $data['foto'] = $request->file('foto')->store('foto/pegawai', 'public');
        }

        $pegawai->update($data);

        session()->flash('success', 'Pegawai berhasil diperbarui.');

        return redirect()->route('admin.pegawai.index');
    }

    public function destroy(Pegawai $pegawai)
    {
        if ($pegawai->foto) {
            Storage::disk('public')->delete($pegawai->foto);
        }

        $pegawai->delete();

        session()->flash('success', 'Pegawai berhasil dihapus.');

        return redirect()->route('admin.pegawai.index');
    }
}
