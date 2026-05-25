<?php

namespace App\Services;

use App\Models\Rapor;
use App\Models\RekapNilai;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class RaporPdfService
{
    public function generate(Rapor $rapor): string
    {
        $rapor->load([
            'siswa.orangTua',
            'kelas',
            'templateRapor.kurikulum',
        ]);

        $rekapNilai = RekapNilai::with('mataPelajaran')
            ->where('siswa_id', $rapor->siswa_id)
            ->where('tahun_pelajaran_id', $rapor->tahun_pelajaran_id)
            ->where('semester', $rapor->semester)
            ->get();

        $tipe = $rapor->templateRapor->tipe;
        $view = $tipe === 'B' ? 'admin.rapor.pdf.tipe-b' : 'admin.rapor.pdf.tipe-a';

        $pdf = Pdf::loadView($view, [
            'rapor' => $rapor,
            'rekapNilai' => $rekapNilai,
        ])->setPaper('a4', 'portrait');

        $filename = 'rapor/rapor-'.$rapor->siswa_id.'-'.$rapor->semester.'.pdf';
        $path = $filename;

        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }
}
