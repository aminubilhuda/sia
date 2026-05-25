<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Traits\HasDataTable;
use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.users.index');
    }

    public function api(Request $request)
    {
        $roleSubquery = DB::raw('(SELECT MIN(roles.name) FROM model_has_roles JOIN roles ON roles.id = model_has_roles.role_id WHERE model_has_roles.model_id = users.id AND model_has_roles.model_type = "App\\Models\\User")');

        return $this->dataTable(
            request: $request,
            query: User::query()->orderBy('name', 'asc')->orderBy($roleSubquery),
            columns: ['name', 'email'],
            searchable: ['name', 'email'],
            mapRow: fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames()->join(', '),
                'is_active' => $user->is_active ? 'Aktif' : 'Nonaktif',
                'last_login_at' => $user->last_login_at?->format('d/m/Y H:i') ?? '-',
            ],
            sortMap: [
                'name' => 'name',
                'email' => 'email',
                'roles' => $roleSubquery,
                'last_login_at' => 'last_login_at',
            ],
        );
    }

    public function create()
    {
        $roles = Role::pluck('name', 'id');
        $siswa = Siswa::where('status', 'Aktif')->orderBy('nama_lengkap')->get();

        return view('admin.users.create', compact('roles', 'siswa'));
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->validated());

        $user->syncRoles($request->role);

        if ($request->role === 'orang_tua' && $request->filled('siswa_ids')) {
            foreach ($request->siswa_ids as $siswaId) {
                OrangTua::firstOrCreate(
                    ['siswa_id' => $siswaId, 'user_id' => $user->id],
                    [
                        'hubungan' => $request->hubungan ?? 'Wali',
                        'nama_lengkap' => $user->name,
                        'telepon' => $request->telepon,
                        'email' => $request->email,
                    ],
                );
            }
        }

        session()->flash('success', 'Pengguna berhasil ditambahkan.');

        return redirect()->route('admin.users.index');
    }

    public function show(User $user)
    {
        $user->load('roles');

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::pluck('name', 'id');
        $userRole = $user->roles->first()?->id;
        $siswa = Siswa::where('status', 'Aktif')->orderBy('nama_lengkap')->get();
        $linkedSiswaIds = OrangTua::where('user_id', $user->id)->pluck('siswa_id')->toArray();

        return view('admin.users.edit', compact('user', 'roles', 'userRole', 'siswa', 'linkedSiswaIds'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        $user->syncRoles($request->role);

        $selectedIds = $request->role === 'orang_tua' ? ($request->siswa_ids ?? []) : [];

        foreach ($selectedIds as $siswaId) {
            OrangTua::firstOrCreate(
                ['siswa_id' => $siswaId, 'user_id' => $user->id],
                [
                    'hubungan' => $request->hubungan ?? 'Wali',
                    'nama_lengkap' => $user->name,
                    'telepon' => $request->telepon,
                    'email' => $request->email,
                ],
            );
        }

        OrangTua::where('user_id', $user->id)
            ->whereNotIn('siswa_id', $selectedIds)
            ->update(['user_id' => null]);

        session()->flash('success', 'Pengguna berhasil diperbarui.');

        return redirect()->route('admin.users.index');
    }

    public function destroy(User $user)
    {
        $user->delete();

        session()->flash('success', 'Pengguna berhasil dihapus.');

        return redirect()->route('admin.users.index');
    }
}
