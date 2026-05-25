@extends('layouts.admin')

@section('title', 'Gaji Pegawai')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 font-headline">Daftar Gaji Pegawai</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola penggajian pegawai.</p>
        </div>
        <a href="{{ route('admin.gaji-pegawai.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Gaji
        </a>
    </div>

    <div x-data="dataTable({
        ajaxUrl: '{{ route('admin.gaji-pegawai.api') }}',
        initialSort: [{ column: 'id', dir: 'desc' }],
        pageSize: 10,
        columns: [
            { title: 'No', field: 'id', width: 60, hozAlign: 'center', formatter: 'rownum' },
            { title: 'Pegawai', field: 'pegawai.nama_lengkap', width: 180 },
            { title: 'Periode', field: 'periode', width: 130 },
            { title: 'Total Penghasilan', field: 'total_penghasilan', width: 140 },
            { title: 'Total Potongan', field: 'total_potongan', width: 130 },
            { title: 'Gaji Bersih', field: 'gaji_bersih', width: 130 },
            { title: 'Status', field: 'status', width: 100 },
            { title: 'Tanggal Bayar', field: 'tanggal_bayar', width: 120 },
            createActionColumn({
                show: '{{ route('admin.gaji-pegawai.show', '__ID__') }}',
                edit: '{{ route('admin.gaji-pegawai.edit', '__ID__') }}',
            }),
        ],
    })">
        <div class="mb-4 flex items-center gap-3">
            <input type="text" x-ref="searchInput" @input.debounce.300ms="search($event.target.value)" placeholder="Cari gaji pegawai..." class="w-full sm:max-w-sm px-4 py-2.5 border border-gray-300 rounded-radius-md text-sm focus:outline-none focus:ring-3 focus:ring-primary/30 focus:border-primary">
        </div>
        <div x-ref="tableEl" class="rounded-radius-md overflow-x-auto min-w-xl shadow-sm"></div>
    </div>

    <x-modal name="delete-gaji-pegawai" title="Konfirmasi Hapus">
        <p class="text-sm text-gray-600">Apakah Anda yakin ingin menghapus data ini?</p>
        <div class="mt-4 flex items-center justify-end gap-3">
            <button type="button" @click="$dispatch('close-modal', 'delete-gaji-pegawai')" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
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
            deleteUrl = '{{ route('admin.gaji-pegawai.destroy', '__ID__') }}'.replace('__ID__', id);
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-gaji-pegawai' }));
        }
    </script>
@endsection
