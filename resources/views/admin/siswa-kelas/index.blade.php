@extends('layouts.admin')

@section('title', 'Anggota Kelas')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl font-semibold text-gray-900 font-headline">Anggota Kelas</h2>
        <p class="text-sm text-gray-500 mt-1">Daftar siswa per kelas. Data diisi otomatis dari sinkronisasi Dapodik.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.dapodik.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-gray-700 text-sm font-semibold rounded-radius-md border border-gray-300 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182" /></svg>
            Sinkron Dapodik
        </a>
    </div>
</div>

<div x-data="dataTable({
    ajaxUrl: '{{ route('admin.siswa-kelas.api') }}',
    initialSort: [{ column: 'kelas_nama', dir: 'asc' }, { column: 'siswa_nama', dir: 'asc' }],
    pageSize: 10,
    columns: [
        { title: 'No', formatter: 'rownum', width: 60, hozAlign: 'center' },
        { title: 'Kelas', field: 'kelas_nama', width: 120 },
        { title: 'NISN', field: 'siswa_nisn', width: 120 },
        { title: 'Nama Siswa', field: 'siswa_nama', width: 200 },
        { title: 'No Absen', field: 'nomor_absen', width: 90, hozAlign: 'center' },
        { title: 'Semester', field: 'semester', width: 100 },
        { title: 'Status', field: 'status', width: 90 },
        { title: 'Tgl Masuk', field: 'tanggal_masuk_kelas', width: 120 },
        createActionColumn({
            show: '{{ route('admin.siswa-kelas.show', '__ID__') }}',
        }),
    ],
})">
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <select x-ref="kelasFilter" @change="window.tabulator?.setFilter('kelas.nama_kelas', '=', $event.target.value)" class="px-4 py-2.5 border border-gray-300 rounded-radius-md text-sm focus:outline-none focus:ring-3 focus:ring-primary/30 focus:border-primary">
            <option value="">Semua Kelas</option>
            @foreach($kelasList as $kelas)
                <option value="{{ $kelas->nama_kelas }}">{{ $kelas->tingkat }} - {{ $kelas->nama_kelas }}</option>
            @endforeach
        </select>
        <input type="text" x-ref="searchInput" @input.debounce.300ms="search($event.target.value)" placeholder="Cari siswa..." class="w-full sm:max-w-sm px-4 py-2.5 border border-gray-300 rounded-radius-md text-sm focus:outline-none focus:ring-3 focus:ring-primary/30 focus:border-primary">
    </div>
    <div x-ref="tableEl" class="rounded-radius-md overflow-x-auto min-w-xl shadow-sm"></div>
</div>

<x-modal name="delete-siswa-kelas" title="Konfirmasi Hapus">
    <p class="text-sm text-gray-600">Apakah Anda yakin ingin menghapus anggota kelas ini?</p>
    <div class="mt-4 flex items-center justify-end gap-3">
        <button type="button" @click="$dispatch('close-modal', 'delete-siswa-kelas')" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
        <form :action="deleteUrl" method="POST">
            @csrf
            @method('DELETE')
            <x-button type="submit" variant="destructive" size="sm">Hapus</x-button>
        </form>
    </div>
</x-modal>

<script>
    let deleteUrl = '';
    function confirmDelete(id) {
        deleteUrl = '{{ route('admin.siswa-kelas.destroy', '__ID__') }}'.replace('__ID__', id);
        window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-siswa-kelas' }));
    }
</script>
@endsection
