<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\OrangTua;
use App\Models\Rapor;
use Illuminate\Support\Facades\Storage;

class RaporController extends Controller
{
    public function index()
    {
        $children = OrangTua::where('user_id', auth()->id())
            ->with(['siswa.kelas', 'siswa.siswaKelas.tahunPelajaran'])
            ->get()
            ->pluck('siswa')
            ->filter()
            ->values();

        $data = [];
        foreach ($children as $child) {
            $rapor = Rapor::where('siswa_id', $child->id)
                ->where('status', 'Terbit')
                ->with('tahunPelajaran', 'templateRapor')
                ->orderByDesc('tahun_pelajaran_id')
                ->orderByDesc('semester')
                ->get();

            $data[$child->id] = $rapor;
        }

        return view('parent.rapor.index', compact('children', 'data'));
    }

    public function download(Rapor $rapor)
    {
        if (! $rapor->file_path || ! Storage::disk('public')->exists($rapor->file_path)) {
            return back()->with('error', 'File rapor tidak ditemukan.');
        }

        $siswa = $rapor->siswa;
        $parent = OrangTua::where('user_id', auth()->id())->where('siswa_id', $siswa->id)->first();

        if (! $parent && ! auth()->user()->hasAnyRole(['super_admin', 'admin_sekolah'])) {
            abort(403);
        }

        $filename = 'Rapor-'.$siswa->nama_lengkap.'-Semester-'.$rapor->semester.'.pdf';

        return Storage::disk('public')->download($rapor->file_path, $filename);
    }
}
