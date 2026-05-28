<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $modulePermissions = [
            'master' => ['view', 'create', 'edit', 'delete'],
            'tahun-pelajaran' => ['view', 'create', 'edit', 'delete', 'activate', 'rollover'],
            'kurikulum' => ['view', 'create', 'edit', 'delete'],
            'jurusan' => ['view', 'create', 'edit', 'delete'],
            'kelas' => ['view', 'create', 'edit', 'delete'],
            'jadwal' => ['view', 'create', 'edit', 'delete'],
            'siswa' => ['view', 'create', 'edit', 'delete', 'import', 'export', 'mutasi'],
            'pegawai' => ['view', 'create', 'edit', 'delete', 'import'],
            'absensi-siswa' => ['view', 'create', 'edit', 'laporan'],
            'absensi-pegawai' => ['view', 'create', 'edit', 'laporan'],
            'nilai' => ['view', 'create', 'edit', 'delete', 'audit'],
            'rapor' => ['view', 'create', 'edit', 'terbitkan', 'cetak'],
            'spp' => ['view', 'create', 'edit', 'delete', 'koreksi', 'laporan'],
            'payroll' => ['view', 'create', 'edit', 'delete', 'proses', 'laporan'],
            'ekstrakurikuler' => ['view', 'create', 'edit', 'delete'],
            'siswa-kelas' => ['view', 'delete'],
            'portal-ortu' => ['view', 'absensi', 'nilai', 'rapor', 'spp', 'profil'],
            'dapodik' => ['view', 'sync'],
            'pengaturan' => ['view', 'edit'],
            'audit-log' => ['view'],
            'laporan' => ['view', 'export'],
        ];

        $permissions = [];

        foreach ($modulePermissions as $module => $actions) {
            foreach ($actions as $action) {
                $permissions[] = Permission::firstOrCreate([
                    'name' => "{$module}.{$action}",
                    'guard_name' => 'web',
                ]);
            }
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->givePermissionTo(Permission::all());

        $rolePermissions = [
            'admin_sekolah' => [
                'master', 'tahun-pelajaran', 'kurikulum', 'jurusan', 'kelas', 'jadwal',
                'siswa', 'pegawai', 'absensi-siswa', 'absensi-pegawai',
                'nilai', 'rapor', 'spp', 'payroll', 'ekstrakurikuler',
                'siswa-kelas', 'dapodik', 'pengaturan', 'audit-log', 'laporan',
            ],
            'kepala_sekolah' => [
                'master', 'tahun-pelajaran', 'kurikulum', 'jurusan', 'kelas',
                'siswa', 'pegawai', 'absensi-siswa', 'absensi-pegawai',
                'nilai', 'rapor', 'spp', 'payroll', 'ekstrakurikuler',
                'dapodik', 'audit-log', 'laporan',
            ],
            'wakasek_kurikulum' => [
                'tahun-pelajaran', 'kurikulum', 'jurusan', 'kelas', 'jadwal',
                'nilai', 'rapor', 'laporan',
            ],
            'wakasek_kesiswaan' => [
                'siswa', 'absensi-siswa', 'ekstrakurikuler', 'laporan',
            ],
            'bendahara' => [
                'spp', 'payroll', 'laporan',
            ],
            'guru' => [
                'kelas', 'absensi-siswa', 'nilai', 'rapor', 'jadwal',
            ],
            'wali_kelas' => [
                'kelas', 'siswa', 'absensi-siswa', 'nilai', 'rapor', 'laporan',
                'jadwal', 'ekstrakurikuler',
            ],
            'guru_bk' => [
                'siswa', 'absensi-siswa', 'laporan',
            ],
            'karyawan' => [
                'absensi-pegawai',
            ],
            'orang_tua' => [
                'portal-ortu',
            ],
            'siswa' => [
                'portal-ortu',
            ],
        ];

        foreach ($rolePermissions as $roleName => $modules) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

            $rolePermissionsList = collect($modules)->flatMap(function ($module) use ($modulePermissions) {
                return collect($modulePermissions[$module] ?? ['view'])->map(fn ($action) => "{$module}.{$action}");
            })->all();

            $role->syncPermissions($rolePermissionsList);
        }
    }
}
