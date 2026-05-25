<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\OrangTua;
use App\Models\PembayaranSpp;
use App\Models\TagihanSpp;
use App\Models\TahunPelajaran;
use Illuminate\Http\Request;

class SppController extends Controller
{
    public function index()
    {
        $children = OrangTua::where('user_id', auth()->id())
            ->with(['siswa.kelas', 'siswa.siswaKelas.tahunPelajaran'])
            ->get()
            ->pluck('siswa')
            ->filter()
            ->values();

        $tahunAktif = TahunPelajaran::where('is_aktif', true)->first();

        $data = [];
        foreach ($children as $child) {
            $tagihan = TagihanSpp::where('siswa_id', $child->id)
                ->where('tahun_pelajaran_id', $tahunAktif?->id)
                ->with('pembayaran')
                ->orderBy('tahun')
                ->orderBy('bulan')
                ->get();

            $data[$child->id] = $tagihan;
        }

        return view('parent.spp.index', compact('children', 'data', 'tahunAktif'));
    }

    public function upload(Request $request, TagihanSpp $tagihan)
    {
        $parent = OrangTua::where('user_id', auth()->id())->where('siswa_id', $tagihan->siswa_id)->first();

        if (! $parent && ! auth()->user()->hasAnyRole(['super_admin', 'admin_sekolah'])) {
            abort(403);
        }

        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        PembayaranSpp::create([
            'tagihan_spp_id' => $tagihan->id,
            'siswa_id' => $tagihan->siswa_id,
            'nomor_kwitansi' => 'SPP-'.now()->year.'-'.str_pad(PembayaranSpp::max('id') + 1, 5, '0', STR_PAD_LEFT),
            'tanggal_bayar' => today(),
            'nominal_bayar' => 0,
            'metode_bayar' => 'Transfer',
            'bukti_bayar' => $path,
            'catatan' => 'Upload mandiri oleh orang tua',
            'diterima_oleh' => auth()->id(),
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }
}
