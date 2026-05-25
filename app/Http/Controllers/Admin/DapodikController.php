<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SyncAllJob;
use App\Jobs\SyncAnggotaKelasJob;
use App\Jobs\SyncEkstrakurikulerJob;
use App\Jobs\SyncJadwalJob;
use App\Jobs\SyncKelasJob;
use App\Jobs\SyncMataPelajaranJob;
use App\Jobs\SyncPenggunaJob;
use App\Jobs\SyncPesertaDidikJob;
use App\Jobs\SyncSekolahJob;
use App\Models\DapodikSyncLog;
use App\Models\Setting;
use App\Services\DapodikService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DapodikController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(DapodikService $dapodik)
    {
        $lastSync = DapodikSyncLog::select('entity', 'status', 'created_at')
            ->latest()
            ->get()
            ->groupBy('entity')
            ->map(fn ($logs) => $logs->first());

        $configured = $dapodik->isConfigured();
        $entities = json_decode(Setting::getValue('dapodik_entities', '[]'), true) ?? [];

        return view('admin.dapodik.index', compact('lastSync', 'configured', 'entities') + [
            'baseUrl' => Setting::getValue('dapodik_base_url'),
            'npsn' => Setting::getValue('dapodik_npsn', '-'),
            'timeout' => Setting::getValue('dapodik_timeout', '30'),
            'retry' => Setting::getValue('dapodik_retry', '3'),
        ]);
    }

    public function settings()
    {
        return view('admin.dapodik.settings', [
            'baseUrl' => Setting::getValue('dapodik_base_url'),
            'apiKey' => Setting::getValue('dapodik_api_key'),
            'npsn' => Setting::getValue('dapodik_npsn'),
            'timeout' => Setting::getValue('dapodik_timeout', '30'),
            'retry' => Setting::getValue('dapodik_retry', '3'),
            'selectedEntities' => json_decode(Setting::getValue('dapodik_entities', '[]'), true) ?? [],
        ]);
    }

    public function settingsUpdate(Request $request)
    {
        $request->validate([
            'dapodik_base_url' => 'required|url',
            'dapodik_api_key' => 'nullable|string',
            'dapodik_npsn' => 'nullable|string|max:20',
            'dapodik_timeout' => 'nullable|integer|min:5|max:120',
            'dapodik_retry' => 'nullable|integer|min:0|max:10',
            'dapodik_entities' => 'nullable|array',
        ]);

        foreach ($request->except('_token') as $key => $value) {
            if (str_starts_with($key, 'dapodik_')) {
                $setting = Setting::firstOrNew(['key' => $key]);
                $setting->value = $key === 'dapodik_entities' ? json_encode($value) : $value;
                $setting->grup = 'dapodik';
                $setting->save();
            }
        }

        session()->flash('success', 'Pengaturan Dapodik berhasil disimpan.');

        return redirect()->route('admin.dapodik.settings');
    }

    public function triggerSync(Request $request)
    {
        $entity = $request->input('entity', 'all');

        match ($entity) {
            'sekolah' => SyncSekolahJob::dispatch(),
            'peserta_didik' => SyncPesertaDidikJob::dispatch(),
            'pengguna' => SyncPenggunaJob::dispatch(),
            'kelas' => SyncKelasJob::dispatch(),
            'jadwal' => SyncJadwalJob::dispatch(),
            'mata_pelajaran' => SyncMataPelajaranJob::dispatch(),
            'ekstrakurikuler' => SyncEkstrakurikulerJob::dispatch(),
            'anggota_kelas' => SyncAnggotaKelasJob::dispatch(),
            default => SyncAllJob::dispatch(),
        };

        session()->flash('success', 'Sinkronisasi Dapodik telah dijadwalkan.');

        return redirect()->route('admin.dapodik.index');
    }

    public function log()
    {
        $logs = DapodikSyncLog::latest()->paginate(20);

        return view('admin.dapodik.log', compact('logs'));
    }

    public function logShow(DapodikSyncLog $log)
    {
        return view('admin.dapodik.log-show', compact('log'));
    }

    public function syncStatus(): JsonResponse
    {
        $entityJobMap = [
            'sekolah' => 'SyncSekolahJob',
            'peserta_didik' => 'SyncPesertaDidikJob',
            'pengguna' => 'SyncPenggunaJob',
            'kelas' => 'SyncKelasJob',
            'mata_pelajaran' => 'SyncMataPelajaranJob',
            'anggota_kelas' => 'SyncAnggotaKelasJob',
            'ekstrakurikuler' => 'SyncEkstrakurikulerJob',
            'jadwal' => 'SyncJadwalJob',
        ];

        $runningJobs = DB::table('jobs')
            ->where('queue', 'default')
            ->orWhere('queue', 'dapodik')
            ->pluck('payload')
            ->map(fn ($p) => json_decode($p, true)['displayName'] ?? '')
            ->filter()
            ->values();

        $lastLogs = DapodikSyncLog::select('entity', 'status', 'message', 'created_at')
            ->latest()
            ->get()
            ->groupBy('entity')
            ->map(fn ($logs) => $logs->first());

        $status = [];
        foreach ($entityJobMap as $entity => $jobClass) {
            $isRunning = $runningJobs->contains(fn ($j) => str_contains($j, $jobClass));
            $log = $lastLogs->get($entity);

            $status[$entity] = [
                'is_running' => $isRunning,
                'last_log' => $log ? [
                    'status' => $log->status,
                    'message' => $log->message,
                    'created_at' => $log->created_at->toIso8601String(),
                    'diff' => $log->created_at->diffForHumans(),
                ] : null,
            ];
        }

        return response()->json($status);
    }

    public function conflict(DapodikService $dapodik)
    {
        $conflicts = $dapodik->isConfigured() ? $dapodik->getConflicts() : [];
        $totalConflicts = array_sum(array_map('count', $conflicts));
        $lastSync = DapodikSyncLog::whereIn('entity', ['sekolah', 'kelas', 'peserta_didik', 'pengguna'])
            ->latest()
            ->get()
            ->groupBy('entity')
            ->map(fn ($logs) => $logs->first());

        return view('admin.dapodik.conflict', compact('conflicts', 'totalConflicts', 'lastSync'));
    }
}
