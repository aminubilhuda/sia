<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\AbsensiSiswa;
use App\Models\OrangTua;
use App\Models\Rapor;
use App\Models\RekapNilai;
use App\Models\TagihanSpp;
use App\Models\TahunPelajaran;

class DashboardController extends Controller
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
            $todayAbsensi = AbsensiSiswa::where('siswa_id', $child->id)
                ->whereDate('tanggal', today())
                ->first();

            $latestRekap = RekapNilai::where('siswa_id', $child->id)
                ->with('mataPelajaran')
                ->orderByDesc('tahun_pelajaran_id')
                ->orderByDesc('semester')
                ->take(5)
                ->get();

            $unpaidSpp = TagihanSpp::where('siswa_id', $child->id)
                ->where('status', '!=', 'Lunas')
                ->count();

            $latestRapor = Rapor::where('siswa_id', $child->id)
                ->where('status', 'Terbit')
                ->latest()
                ->first();

            $data[$child->id] = [
                'absensi_hari_ini' => $todayAbsensi,
                'nilai_terbaru' => $latestRekap,
                'tagihan_belum_bayar' => $unpaidSpp,
                'rapor_terbaru' => $latestRapor,
            ];
        }

        return view('parent.dashboard', compact('children', 'data', 'tahunAktif'));
    }
}
