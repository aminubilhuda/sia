@extends('layouts.admin')

@section('title', 'Kelas')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 font-headline">Daftar Kelas</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data kelas.</p>
        </div>
        <a href="{{ route('admin.kelas.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Kelas
        </a>
    </div>

    <div x-data="dataTable({
        ajaxUrl: '{{ route('admin.kelas.api') }}',
        initialSort: [{ column: 'nama_kelas', dir: 'asc' }],
        pageSize: 10,
        columns: [
            { title: 'No', field: 'id', width: 60, hozAlign: 'center', formatter: 'rownum' },
            { title: 'Nama Kelas', field: 'nama_kelas', width: 150 },
            { title: 'Tingkat', field: 'tingkat', width: 90 },
            { title: 'Jurusan', field: 'jurusan', width: 120, sorter: 'string' },
            { title: 'Wali Kelas', field: 'wali_kelas_nama', width: 160 },
            { title: 'Kurikulum', field: 'kurikulum_nama', width: 140 },
            { title: 'Tahun Pelajaran', field: 'tahun_pelajaran_nama', width: 150 },
            { title: 'Kapasitas', field: 'kapasitas', width: 100, hozAlign: 'center' },
            createActionColumn({
                show: '{{ route('admin.kelas.show', '__ID__') }}',
                edit: '{{ route('admin.kelas.edit', '__ID__') }}',
            }),
        ],
    })">
        <div class="mb-4 flex items-center gap-3">
            <input type="text" x-ref="searchInput" @input.debounce.300ms="search($event.target.value)" placeholder="Cari kelas..." class="w-full sm:max-w-sm px-4 py-2.5 border border-gray-300 rounded-radius-md text-sm focus:outline-none focus:ring-3 focus:ring-primary/30 focus:border-primary">
        </div>
        <div x-ref="tableEl" class="rounded-radius-md overflow-x-auto min-w-xl shadow-sm"></div>
    </div>

    <x-modal name="delete-kelas" title="Konfirmasi Hapus">
        <p class="text-sm text-gray-600">Apakah Anda yakin ingin menghapus data ini?</p>
        <div class="mt-4 flex items-center justify-end gap-3">
            <button type="button" @click="$dispatch('close-modal', 'delete-kelas')" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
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
            deleteUrl = '{{ route('admin.kelas.destroy', '__ID__') }}'.replace('__ID__', id);
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-kelas' }));
        }
    </script>
@endsection
