<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\OrangTua;

class ProfilController extends Controller
{
    public function index()
    {
        $children = OrangTua::where('user_id', auth()->id())
            ->with(['siswa.kelas', 'siswa.orangTua' => function ($q) {
                $q->where('user_id', auth()->id());
            }])
            ->get()
            ->pluck('siswa')
            ->filter()
            ->values();

        return view('parent.profil.index', compact('children'));
    }
}
