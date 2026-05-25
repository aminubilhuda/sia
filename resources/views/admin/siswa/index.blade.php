@extends('layouts.admin')

@section('title', 'Siswa')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 font-headline">Daftar Siswa</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data siswa.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 w-full sm:w-auto">
            <a href="{{ route('admin.siswa.import') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-primary border border-primary text-sm font-semibold rounded-radius-md hover:bg-primary-light transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                </svg>
                Import
            </a>
            <a href="{{ route('admin.siswa.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Siswa
            </a>
        </div>
    </div>

    <div x-data="dataTable({
        ajaxUrl: '{{ route('admin.siswa.api') }}',
        initialSort: [{ column: 'nama_lengkap', dir: 'asc' }],
        pageSize: 10,
        columns: createSiswaColumns({
            show: '{{ route('admin.siswa.show', '__ID__') }}',
            edit: '{{ route('admin.siswa.edit', '__ID__') }}',
        }),
    })">
        <div class="mb-4 flex items-center gap-3">
            <input type="text" x-ref="searchInput" @input.debounce.300ms="search($event.target.value)" placeholder="Cari NISN, nama, atau NIS..." class="w-full sm:max-w-sm px-4 py-2.5 border border-gray-300 rounded-radius-md text-sm focus:outline-none focus:ring-3 focus:ring-primary/30 focus:border-primary">
        </div>
        <div x-ref="tableEl" class="rounded-radius-md overflow-x-auto min-w-xl shadow-sm"></div>
    </div>

    <x-modal name="delete-siswa" title="Konfirmasi Hapus">
        <p class="text-sm text-gray-600">Apakah Anda yakin ingin menghapus siswa ini?</p>
        <div class="mt-4 flex items-center justify-end gap-3">
            <button type="button" @click="$dispatch('close-modal', 'delete-siswa')" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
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
            deleteUrl = '{{ route('admin.siswa.destroy', '__ID__') }}'.replace('__ID__', id);
            Alpine.store('modal')?.open('delete-siswa') || window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-siswa' }));
        }
    </script>
@endsection
