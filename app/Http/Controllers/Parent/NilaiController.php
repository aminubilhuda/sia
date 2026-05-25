<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\OrangTua;
use App\Models\RekapNilai;
use App\Models\TahunPelajaran;

class NilaiController extends Controller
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
        $semester = request('semester', $tahunAktif?->semester_aktif ?? 1);

        $data = [];
        foreach ($children as $child) {
            $rekapNilai = RekapNilai::where('siswa_id', $child->id)
                ->where('tahun_pelajaran_id', $tahunAktif?->id)
                ->where('semester', $semester)
                ->with('mataPelajaran')
                ->get();

            $data[$child->id] = $rekapNilai;
        }

        return view('parent.nilai.index', compact('children', 'data', 'tahunAktif', 'semester'));
    }
}
