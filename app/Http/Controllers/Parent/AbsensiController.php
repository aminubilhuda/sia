<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\AbsensiSiswa;
use App\Models\OrangTua;
use App\Models\TahunPelajaran;

class AbsensiController extends Controller
{
    public function index()
    {
        $children = OrangTua::where('user_id', auth()->id())
            ->with(['siswa.kelas', 'siswa.siswaKelas.tahunPelajaran'])
            ->get()
            ->pluck('siswa')
            ->filter()
            ->values();

        $bulan = request('bulan', now()->month);
        $tahun = request('tahun', now()->year);

        $tahunAktif = TahunPelajaran::where('is_aktif', true)->first();

        $data = [];
        foreach ($children as $child) {
            $absensi = AbsensiSiswa::where('siswa_id', $child->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->where('tahun_pelajaran_id', $tahunAktif?->id)
                ->get();

            $rekap = [
                'Hadir' => $absensi->where('status', 'Hadir')->count(),
                'Sakit' => $absensi->where('status', 'Sakit')->count(),
                'Izin' => $absensi->where('status', 'Izin')->count(),
                'Alpa' => $absensi->where('status', 'Alpa')->count(),
                'Terlambat' => $absensi->where('status', 'Terlambat')->count(),
            ];

            $data[$child->id] = [
                'absensi' => $absensi,
                'rekap' => $rekap,
                'total' => $absensi->count(),
            ];
        }

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return view('parent.absensi.index', compact('children', 'data', 'bulan', 'tahun', 'bulanList', 'tahunAktif'));
    }
}
