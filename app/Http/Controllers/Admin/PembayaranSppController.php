<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePembayaranSppRequest;
use App\Http\Requests\UpdatePembayaranSppRequest;
use App\Http\Traits\HasDataTable;
use App\Models\PembayaranSpp;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranSppController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.pembayaran-spp.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: PembayaranSpp::with(['tagihan.siswa', 'siswa', 'diterimaOleh'])->orderBy('id', 'desc'),
            columns: ['nomor_kwitansi', 'siswa.nama_lengkap', 'tanggal_bayar', 'nominal_bayar', 'metode_bayar', 'status'],
            searchable: ['nomor_kwitansi', 'siswa.nama_lengkap'],
            sortMap: ['tagihan' => 'tagihan_spp_id'],
        );
    }

    public function create()
    {
        $tagihan = TagihanSpp::all();
        $siswa = Siswa::all();

        return view('admin.pembayaran-spp.create', compact('tagihan', 'siswa'));
    }

    public function store(StorePembayaranSppRequest $request)
    {
        $data = $request->validated();
        $data['diterima_oleh'] = auth()->id();

        if ($request->hasFile('bukti_bayar')) {
            $data['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti-bayar', 'public');
        }

        PembayaranSpp::create($data);

        session()->flash('success', 'Pembayaran SPP berhasil ditambahkan.');

        return redirect()->route('admin.pembayaran-spp.index');
    }

    public function show(PembayaranSpp $pembayaranSpp)
    {
        $pembayaranSpp->load(['tagihan.siswa', 'siswa', 'diterimaOleh']);

        return view('admin.pembayaran-spp.show', compact('pembayaranSpp'));
    }

    public function edit(PembayaranSpp $pembayaranSpp)
    {
        $tagihan = TagihanSpp::all();
        $siswa = Siswa::all();

        return view('admin.pembayaran-spp.edit', compact('pembayaranSpp', 'tagihan', 'siswa'));
    }

    public function update(UpdatePembayaranSppRequest $request, PembayaranSpp $pembayaranSpp)
    {
        $data = $request->validated();

        if ($request->hasFile('bukti_bayar')) {
            if ($pembayaranSpp->bukti_bayar) {
                Storage::disk('public')->delete($pembayaranSpp->bukti_bayar);
            }

            $data['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti-bayar', 'public');
        }

        $pembayaranSpp->update($data);

        session()->flash('success', 'Pembayaran SPP berhasil diperbarui.');

        return redirect()->route('admin.pembayaran-spp.index');
    }

    public function destroy(PembayaranSpp $pembayaranSpp)
    {
        if ($pembayaranSpp->bukti_bayar) {
            Storage::disk('public')->delete($pembayaranSpp->bukti_bayar);
        }

        $pembayaranSpp->delete();

        session()->flash('success', 'Pembayaran SPP berhasil dihapus.');

        return redirect()->route('admin.pembayaran-spp.index');
    }
}
