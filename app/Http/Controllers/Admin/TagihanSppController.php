<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagihanSppRequest;
use App\Http\Requests\UpdateTagihanSppRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use App\Models\TahunPelajaran;
use App\Models\TarifSpp;
use Illuminate\Http\Request;

class TagihanSppController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.tagihan-spp.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: TagihanSpp::with(['siswa', 'tarifSpp', 'tahunPelajaran'])->orderBy('id', 'desc'),
            columns: ['siswa.nama_lengkap', 'tahunPelajaran.nama', 'bulan', 'tahun', 'tarifSpp.nama_tarif', 'nominal_tagihan', 'diskon', 'denda', 'nominal_akhir', 'status', 'tanggal_jatuh_tempo'],
            searchable: ['siswa.nama_lengkap'],
            sortMap: [
                'tahun_pelajaran.nama' => 'tahunPelajaran.nama',
                'tarif_spp.nama_tarif' => 'tarifSpp.nama_tarif',
                'total' => 'nominal_akhir',
            ],
        );
    }

    public function create()
    {
        $siswa = Siswa::all();
        $tahunPelajarans = TahunPelajaran::all();
        $tarifSpp = TarifSpp::all();

        return view('admin.tagihan-spp.create', compact('siswa', 'tahunPelajarans', 'tarifSpp'));
    }

    public function store(StoreTagihanSppRequest $request)
    {
        $data = $request->validated();
        $data['nominal_akhir'] = $data['nominal_tagihan'] - ($data['diskon'] ?? 0) + ($data['denda'] ?? 0);

        TagihanSpp::create($data);

        session()->flash('success', 'Tagihan SPP berhasil ditambahkan.');

        return redirect()->route('admin.tagihan-spp.index');
    }

    public function show(TagihanSpp $tagihanSpp)
    {
        $tagihanSpp->load(['siswa', 'tarifSpp', 'tahunPelajaran']);
        $tagihan = $tagihanSpp;

        return view('admin.tagihan-spp.show', compact('tagihan'));
    }

    public function edit(TagihanSpp $tagihanSpp)
    {
        $tagihan = $tagihanSpp;
        $siswa = Siswa::all();
        $tahunPelajarans = TahunPelajaran::all();
        $tarifSpp = TarifSpp::all();

        return view('admin.tagihan-spp.edit', compact('tagihan', 'siswa', 'tahunPelajarans', 'tarifSpp'));
    }

    public function update(UpdateTagihanSppRequest $request, TagihanSpp $tagihanSpp)
    {
        $data = $request->validated();
        $data['nominal_akhir'] = $data['nominal_tagihan'] - ($data['diskon'] ?? 0) + ($data['denda'] ?? 0);

        $tagihanSpp->update($data);

        session()->flash('success', 'Tagihan SPP berhasil diperbarui.');

        return redirect()->route('admin.tagihan-spp.index');
    }

    public function destroy(TagihanSpp $tagihanSpp)
    {
        $tagihanSpp->delete();

        session()->flash('success', 'Tagihan SPP berhasil dihapus.');

        return redirect()->route('admin.tagihan-spp.index');
    }
}
