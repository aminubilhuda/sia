@extends('layouts.admin')

@section('title', 'Jadwal Pelajaran')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 font-headline">Jadwal Pelajaran</h2>
            <p class="text-sm text-gray-500 mt-1">Atur jadwal mengajar.</p>
        </div>
        <a href="{{ route('admin.jadwal-pelajaran.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Jadwal
        </a>
    </div>

    <div x-data="dataTable({
        ajaxUrl: '{{ route('admin.jadwal-pelajaran.api') }}',
        initialSort: [{ column: 'id', dir: 'desc' }],
        pageSize: 10,
        columns: [
            { title: 'No', field: 'id', width: 60, hozAlign: 'center', formatter: 'rownum' },
            { title: 'Kelas', field: 'kelas.nama_kelas', width: 120 },
            { title: 'Mapel', field: 'mataPelajaran.nama', width: 160 },
            { title: 'Guru', field: 'pegawai.nama_lengkap', width: 160 },
            { title: 'Hari', field: 'hari', width: 100 },
            { title: 'Jam', field: 'jam', width: 120 },
            { title: 'Ruangan', field: 'ruangan', width: 120 },
            { title: 'Semester', field: 'semester', width: 100 },
            createActionColumn({
                show: '{{ route('admin.jadwal-pelajaran.show', '__ID__') }}',
                edit: '{{ route('admin.jadwal-pelajaran.edit', '__ID__') }}',
            }),
        ],
    })">
        <div class="mb-4 flex items-center gap-3">
            <input type="text" x-ref="searchInput" @input.debounce.300ms="search($event.target.value)" placeholder="Cari jadwal..." class="w-full sm:max-w-sm px-4 py-2.5 border border-gray-300 rounded-radius-md text-sm focus:outline-none focus:ring-3 focus:ring-primary/30 focus:border-primary">
        </div>
        <div x-ref="tableEl" class="rounded-radius-md overflow-x-auto min-w-xl shadow-sm"></div>
    </div>

    <x-modal name="delete-jadwal-pelajaran" title="Konfirmasi Hapus">
        <p class="text-sm text-gray-600">Apakah Anda yakin ingin menghapus data ini?</p>
        <div class="mt-4 flex items-center justify-end gap-3">
            <button type="button" @click="$dispatch('close-modal', 'delete-jadwal-pelajaran')" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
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
            deleteUrl = '{{ route('admin.jadwal-pelajaran.destroy', '__ID__') }}'.replace('__ID__', id);
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-jadwal-pelajaran' }));
        }
    </script>
@endsection
