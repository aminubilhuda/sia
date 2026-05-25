@extends('layouts.admin')

@section('title', 'Tahun Pelajaran')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 font-headline">Daftar Tahun Pelajaran</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola tahun ajaran dan semester aktif.</p>
        </div>
        <a href="{{ route('admin.tahun-pelajaran.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Tahun Pelajaran
        </a>
    </div>

    <div x-data="dataTable({
        ajaxUrl: '{{ route('admin.tahun-pelajaran.api') }}',
        initialSort: [{ column: 'id', dir: 'desc' }],
        pageSize: 10,
        columns: [
            { title: 'No', field: 'id', width: 60, hozAlign: 'center', formatter: 'rownum' },
            { title: 'Nama', field: 'nama', width: 160 },
            { title: 'Tanggal Mulai', field: 'tanggal_mulai', width: 130 },
            { title: 'Tanggal Selesai', field: 'tanggal_selesai', width: 130 },
            { title: 'Semester Aktif', field: 'semester_aktif', width: 120 },
            { title: 'Status', field: 'is_aktif', width: 100 },
            createActionColumn({
                show: '{{ route('admin.tahun-pelajaran.show', '__ID__') }}',
                edit: '{{ route('admin.tahun-pelajaran.edit', '__ID__') }}',
            }),
        ],
    })">
        <div class="mb-4 flex items-center gap-3">
            <input type="text" x-ref="searchInput" @input.debounce.300ms="search($event.target.value)" placeholder="Cari tahun pelajaran..." class="w-full sm:max-w-sm px-4 py-2.5 border border-gray-300 rounded-radius-md text-sm focus:outline-none focus:ring-3 focus:ring-primary/30 focus:border-primary">
        </div>
        <div x-ref="tableEl" class="rounded-radius-md overflow-x-auto min-w-xl shadow-sm"></div>
    </div>

    <x-modal name="delete-tahun-pelajaran" title="Konfirmasi Hapus">
        <p class="text-sm text-gray-600">Apakah Anda yakin ingin menghapus data ini?</p>
        <div class="mt-4 flex items-center justify-end gap-3">
            <button type="button" @click="$dispatch('close-modal', 'delete-tahun-pelajaran')" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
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
            deleteUrl = '{{ route('admin.tahun-pelajaran.destroy', '__ID__') }}'.replace('__ID__', id);
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-tahun-pelajaran' }));
        }
    </script>
@endsection
