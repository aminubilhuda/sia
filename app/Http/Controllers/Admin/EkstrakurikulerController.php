<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEkstrakurikulerRequest;
use App\Http\Requests\UpdateEkstrakurikulerRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Ekstrakurikuler;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.ekstrakurikuler.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: Ekstrakurikuler::with(['pembina'])->orderBy('id', 'desc'),
            columns: ['nama', 'pembina.nama_lengkap', 'hari', 'jam_mulai', 'jam_selesai', 'tempat', 'kuota', 'is_active'],
            searchable: ['nama', 'pembina.nama_lengkap'],
            sortMap: ['jam' => 'jam_mulai'],
        );
    }

    public function create()
    {
        $pegawai = Pegawai::all();

        return view('admin.ekstrakurikuler.create', compact('pegawai'));
    }

    public function store(StoreEkstrakurikulerRequest $request)
    {
        Ekstrakurikuler::create($request->validated());

        session()->flash('success', 'Ekstrakurikuler berhasil ditambahkan.');

        return redirect()->route('admin.ekstrakurikuler.index');
    }

    public function show(Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->load('pembina');

        return view('admin.ekstrakurikuler.show', compact('ekstrakurikuler'));
    }

    public function edit(Ekstrakurikuler $ekstrakurikuler)
    {
        $pegawai = Pegawai::all();

        return view('admin.ekstrakurikuler.edit', compact('ekstrakurikuler', 'pegawai'));
    }

    public function update(UpdateEkstrakurikulerRequest $request, Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->update($request->validated());

        session()->flash('success', 'Ekstrakurikuler berhasil diperbarui.');

        return redirect()->route('admin.ekstrakurikuler.index');
    }

    public function destroy(Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->delete();

        session()->flash('success', 'Ekstrakurikuler berhasil dihapus.');

        return redirect()->route('admin.ekstrakurikuler.index');
    }
}
