<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrangTuaRequest;
use App\Http\Requests\UpdateOrangTuaRequest;
use App\Http\Traits\HasDataTable;
use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;

class OrangTuaController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.orang-tua.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: OrangTua::with(['siswa'])->orderBy(
                Siswa::select('nama_lengkap')
                    ->whereColumn('siswa.id', 'orang_tua.siswa_id')
                    ->take(1)
            ),
            columns: ['siswa.nama_lengkap', 'hubungan', 'nama_lengkap', 'pekerjaan', 'telepon', 'is_wali_utama'],
            searchable: ['siswa.nama_lengkap', 'nama_lengkap'],
            mapRow: fn ($item) => [
                'id' => $item->id,
                'siswa_nama' => $item->siswa?->nama_lengkap,
                'hubungan' => $item->hubungan,
                'nama_lengkap' => $item->nama_lengkap,
                'pekerjaan' => $item->pekerjaan,
                'telepon' => $item->telepon,
                'is_wali_utama' => $item->is_wali_utama,
            ],
            sortMap: [
                'siswa_nama' => 'siswa.nama_lengkap',
                'hubungan' => 'hubungan',
                'nama_lengkap' => 'nama_lengkap',
                'pekerjaan' => 'pekerjaan',
                'telepon' => 'telepon',
            ],
        );
    }

    public function create()
    {
        $siswa = Siswa::orderBy('nama_lengkap')->get();
        $users = User::role('orang_tua')->orderBy('name')->get();

        return view('admin.orang-tua.create', compact('siswa', 'users'));
    }

    public function store(StoreOrangTuaRequest $request)
    {
        OrangTua::create($request->validated());

        session()->flash('success', 'Data orang tua berhasil ditambahkan.');

        return redirect()->route('admin.orang-tua.index');
    }

    public function show(OrangTua $orangTua)
    {
        $orangTua->load('siswa');

        return view('admin.orang-tua.show', compact('orangTua'));
    }

    public function edit(OrangTua $orangTua)
    {
        $siswa = Siswa::orderBy('nama_lengkap')->get();
        $users = User::role('orang_tua')->orderBy('name')->get();

        return view('admin.orang-tua.edit', compact('orangTua', 'siswa', 'users'));
    }

    public function update(UpdateOrangTuaRequest $request, OrangTua $orangTua)
    {
        $orangTua->update($request->validated());

        session()->flash('success', 'Data orang tua berhasil diperbarui.');

        return redirect()->route('admin.orang-tua.index');
    }

    public function destroy(OrangTua $orangTua)
    {
        $orangTua->delete();

        session()->flash('success', 'Data orang tua berhasil dihapus.');

        return redirect()->route('admin.orang-tua.index');
    }

    public function link()
    {
        $users = User::role('orang_tua')->orderBy('name')->get();
        $siswa = Siswa::orderBy('nama_lengkap')->get();

        return view('admin.orang-tua.link', compact('users', 'siswa'));
    }

    public function linkStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'siswa_ids' => 'required|array|min:1',
            'siswa_ids.*' => 'exists:siswa,id',
            'hubungan' => 'required|string|max:50',
        ]);

        $user = User::findOrFail($request->user_id);
        $count = 0;

        foreach ($request->siswa_ids as $siswaId) {
            $exists = OrangTua::where('siswa_id', $siswaId)
                ->where('user_id', $request->user_id)
                ->exists();

            if (! $exists) {
                OrangTua::create([
                    'siswa_id' => $siswaId,
                    'user_id' => $request->user_id,
                    'hubungan' => $request->hubungan,
                    'nama_lengkap' => $user->name,
                    'is_wali_utama' => true,
                ]);
                $count++;
            }
        }

        session()->flash('success', "Berhasil menghubungkan {$user->name} dengan {$count} siswa.");

        return redirect()->route('admin.orang-tua.link');
    }
}
