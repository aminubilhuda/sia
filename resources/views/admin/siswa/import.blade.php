@extends('layouts.admin')

@section('title', 'Import Siswa')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.siswa.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <x-card title="Import Data Siswa" subtitle="Upload file Excel (xlsx, xls, csv) dengan format yang sesuai">
                <div class="mb-6">
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-2">File Excel</label>
                    <input type="file" name="file" id="file" accept=".xlsx,.xls,.csv"
                        class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all file:mr-3 file:py-1.5 file:px-3 file:rounded-radius-sm file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                    @error('file') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    <p class="mt-2 text-xs text-gray-500">Format: XLSX, XLS, atau CSV. Maksimal 5MB.</p>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-radius-sm p-4 mb-6">
                    <h4 class="text-sm font-semibold text-blue-800 mb-2">Format Kolom Excel</h4>
                    <p class="text-xs text-blue-700 mb-2">Baris pertama harus berisi header. Kolom yang didukung:</p>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-1 text-xs text-blue-700">
                        <span class="font-medium">nisn</span>
                        <span class="font-medium">nis *</span>
                        <span class="font-medium">nama_lengkap *</span>
                        <span>nama_panggilan</span>
                        <span class="font-medium">jenis_kelamin * (L/P)</span>
                        <span class="font-medium">tempat_lahir *</span>
                        <span class="font-medium">tanggal_lahir *</span>
                        <span class="font-medium">agama *</span>
                        <span class="font-medium">alamat *</span>
                        <span>rt_rw</span>
                        <span>kelurahan</span>
                        <span>kecamatan</span>
                        <span>kota</span>
                        <span>provinsi</span>
                        <span>kode_pos</span>
                        <span>telepon</span>
                        <span>email</span>
                        <span>anak_ke</span>
                        <span>jumlah_saudara</span>
                        <span>tinggi_badan</span>
                        <span>berat_badan</span>
                        <span>golongan_darah</span>
                        <span>kebutuhan_khusus</span>
                        <span>asal_sekolah</span>
                        <span class="font-medium">tanggal_masuk *</span>
                        <span class="font-medium">status *</span>
                    </div>
                    <p class="text-xs text-blue-700 mt-2">* = wajib diisi</p>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('admin.siswa.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
                    <x-button type="submit" variant="primary" size="md">Import</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
