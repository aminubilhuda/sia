@extends('layouts.admin')

@section('title', 'Tagihan SPP')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 font-headline">Daftar Tagihan SPP</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola tagihan SPP siswa.</p>
        </div>
        <a href="{{ route('admin.tagihan-spp.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Tagihan
        </a>
    </div>

    <div x-data="dataTable({
        ajaxUrl: '{{ route('admin.tagihan-spp.api') }}',
        initialSort: [{ column: 'id', dir: 'desc' }],
        pageSize: 10,
        columns: [
            { title: 'No', field: 'id', width: 60, hozAlign: 'center', formatter: 'rownum' },
            { title: 'Siswa', field: 'siswa.nama_lengkap', width: 160 },
            { title: 'Tahun Pelajaran', field: 'tahunPelajaran.nama', width: 150 },
            { title: 'Bulan', field: 'bulan', width: 100 },
            { title: 'Tahun', field: 'tahun', width: 80 },
            { title: 'Tarif', field: 'tarifSpp.nama_tarif', width: 140 },
            { title: 'Nominal', field: 'nominal_tagihan', width: 120 },
            { title: 'Diskon', field: 'diskon', width: 100 },
            { title: 'Denda', field: 'denda', width: 100 },
            { title: 'Total', field: 'nominal_akhir', width: 120 },
            { title: 'Status', field: 'status', width: 140 },
            { title: 'Jatuh Tempo', field: 'tanggal_jatuh_tempo', width: 120 },
            createActionColumn({
                show: '{{ route('admin.tagihan-spp.show', '__ID__') }}',
                edit: '{{ route('admin.tagihan-spp.edit', '__ID__') }}',
            }),
        ],
    })">
        <div class="mb-4 flex items-center gap-3">
            <input type="text" x-ref="searchInput" @input.debounce.300ms="search($event.target.value)" placeholder="Cari tagihan..." class="w-full sm:max-w-sm px-4 py-2.5 border border-gray-300 rounded-radius-md text-sm focus:outline-none focus:ring-3 focus:ring-primary/30 focus:border-primary">
        </div>
        <div x-ref="tableEl" class="rounded-radius-md overflow-x-auto min-w-xl shadow-sm"></div>
    </div>

    <x-modal name="delete-tagihan-spp" title="Konfirmasi Hapus">
        <p class="text-sm text-gray-600">Apakah Anda yakin ingin menghapus data ini?</p>
        <div class="mt-4 flex items-center justify-end gap-3">
            <button type="button" @click="$dispatch('close-modal', 'delete-tagihan-spp')" class="text-sm text-gray-500 hover:text-gray-700">Batal</button>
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
            deleteUrl = '{{ route('admin.tagihan-spp.destroy', '__ID__') }}'.replace('__ID__', id);
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-tagihan-spp' }));
        }
    </script>
@endsection
