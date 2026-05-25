@extends('layouts.admin')

@section('title', 'Orang Tua / Wali')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 font-headline">Daftar Orang Tua / Wali</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data orang tua dan wali siswa.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.orang-tua.link') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-gray-700 text-sm font-semibold rounded-radius-md border border-gray-300 hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m9.86 0l3.537 3.535a4.5 4.5 0 01-6.364 6.364l-4.5-4.5a4.5 4.5 0 010-6.364l1.757-1.757" />
                </svg>
                Link Orang Tua
            </a>
            <a href="{{ route('admin.orang-tua.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Orang Tua / Wali
            </a>
        </div>
    </div>

    <div x-data="dataTable({
        ajaxUrl: '{{ route('admin.orang-tua.api') }}',
        initialSort: [{ column: 'siswa_nama', dir: 'asc' }],
        pageSize: 10,
        columns: [
            { title: 'No', field: 'id', width: 60, hozAlign: 'center', formatter: 'rownum' },
            { title: 'Nama Lengkap', field: 'nama_lengkap', width: 180 },
            { title: 'Hubungan', field: 'hubungan', width: 120 },
            { title: 'Siswa', field: 'siswa_nama', width: 160 },
            { title: 'Telepon', field: 'telepon', width: 140 },
            { title: 'Wali Utama', field: 'is_wali_utama', width: 100 },
            createActionColumn({
                show: '{{ route('admin.orang-tua.show', '__ID__') }}',
                edit: '{{ route('admin.orang-tua.edit', '__ID__') }}',
            }),
        ],
    })">
        <div class="mb-4 flex items-center gap-3">
            <input type="text" x-ref="searchInput" @input.debounce.300ms="search($event.target.value)" placeholder="Cari orang tua..." class="w-full sm:max-w-sm px-4 py-2.5 border border-gray-300 rounded-radius-md text-sm focus:outline-none focus:ring-3 focus:ring-primary/30 focus:border-primary">
        </div>
        <div x-ref="tableEl" class="rounded-radius-md overflow-x-auto min-w-xl shadow-sm"></div>
    </div>

    <x-modal name="delete-orang-tua" title="Konfirmasi Hapus">
        <p class="text-sm text-gray-600">Apakah Anda yakin ingin menghapus data ini?</p>
        <div class="mt-4 flex items-center justify-end gap-3">
            <button type="button" @click="$dispatch('close-modal', 'delete-orang-tua')" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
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
            deleteUrl = '{{ route('admin.orang-tua.destroy', '__ID__') }}'.replace('__ID__', id);
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-orang-tua' }));
        }
    </script>
@endsection
