@extends('layouts.admin')

@section('title', 'Pratinjau Rapor')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-900 font-headline">Pratinjau Rapor</h2>
                <p class="text-sm text-gray-500 mt-1">Lihat detail rapor sebelum diterbitkan.</p>
            </div>
            <div class="flex gap-3">
                @if ($rapor->status === 'Draft')
                    <a href="{{ route('admin.rapor.edit', $rapor) }}">
                        <x-button variant="secondary" size="sm">Edit</x-button>
                    </a>
                @endif
                <a href="{{ route('admin.rapor.index') }}">
                    <x-button variant="ghost" size="sm">Kembali</x-button>
                </a>
            </div>
        </div>

        <x-card padding="false">
            <div class="p-8">
                <div class="text-center border-b-2 border-gray-800 pb-6 mb-6">
                    <div class="flex items-center justify-center gap-4 mb-2">
                        <div class="w-16 h-16 rounded-radius-md bg-primary flex items-center justify-center text-white font-bold text-2xl font-headline">S</div>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-900 font-headline uppercase">{{ config('app.name') }}</h2>
                    <h3 class="text-base font-semibold text-gray-900 font-headline mt-4 uppercase">RAPOR HASIL BELAJAR</h3>
                </div>

                <div class="mb-6">
                    <h4 class="text-sm font-semibold text-gray-700 uppercase mb-3 pb-2 border-b border-gray-200">Identitas Siswa</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div class="flex gap-2">
                            <span class="text-gray-500 w-32 shrink-0">Nama</span>
                            <span class="text-gray-900 font-medium">: {{ $rapor->siswa?->nama_lengkap ?? '-' }}</span>
                        </div>
                        <div class="flex gap-2">
                            <span class="text-gray-500 w-32 shrink-0">NIS / NISN</span>
                            <span class="text-gray-900 font-medium">: {{ $rapor->siswa?->nis ?? '-' }} / {{ $rapor->siswa?->nisn ?? '-' }}</span>
                        </div>
                        <div class="flex gap-2">
                            <span class="text-gray-500 w-32 shrink-0">Kelas</span>
                            <span class="text-gray-900 font-medium">: {{ $rapor->kelas?->nama_kelas ?? '-' }}</span>
                        </div>
                        <div class="flex gap-2">
                            <span class="text-gray-500 w-32 shrink-0">Semester</span>
                            <span class="text-gray-900 font-medium">: {{ $rapor->semester }} ({{ $rapor->semester == 1 ? 'Ganjil' : 'Genap' }})</span>
                        </div>
                        <div class="flex gap-2">
                            <span class="text-gray-500 w-32 shrink-0">Tahun Pelajaran</span>
                            <span class="text-gray-900 font-medium">: {{ $rapor->tahunPelajaran?->nama ?? '-' }}</span>
                        </div>
                        <div class="flex gap-2">
                            <span class="text-gray-500 w-32 shrink-0">Template</span>
                            <span class="text-gray-900 font-medium">: {{ $rapor->templateRapor?->nama ?? '-' }} (Tipe {{ $rapor->templateRapor?->tipe ?? '-' }})</span>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h4 class="text-sm font-semibold text-gray-700 uppercase mb-3 pb-2 border-b border-gray-200">Data Kehadiran</h4>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                        <div class="bg-green-50 rounded-radius-sm p-3 text-center">
                            <p class="text-xs text-gray-500 uppercase">Hadir</p>
                            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $rapor->total_kehadiran_hadir ?? 0 }}</p>
                        </div>
                        <div class="bg-yellow-50 rounded-radius-sm p-3 text-center">
                            <p class="text-xs text-gray-500 uppercase">Sakit</p>
                            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $rapor->total_kehadiran_sakit ?? 0 }}</p>
                        </div>
                        <div class="bg-blue-50 rounded-radius-sm p-3 text-center">
                            <p class="text-xs text-gray-500 uppercase">Izin</p>
                            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $rapor->total_kehadiran_izin ?? 0 }}</p>
                        </div>
                        <div class="bg-red-50 rounded-radius-sm p-3 text-center">
                            <p class="text-xs text-gray-500 uppercase">Alpa</p>
                            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $rapor->total_kehadiran_alpa ?? 0 }}</p>
                        </div>
                        <div class="bg-gray-100 rounded-radius-sm p-3 text-center">
                            <p class="text-xs text-gray-500 uppercase">Hari Efektif</p>
                            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $rapor->total_hari_efektif ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h4 class="text-sm font-semibold text-gray-700 uppercase mb-3 pb-2 border-b border-gray-200">Nilai Mata Pelajaran</h4>
                    <div class="overflow-x-auto border border-gray-200 rounded-radius-sm">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="text-center px-3 py-2 font-semibold text-gray-700 w-12">No</th>
                                    <th class="text-left px-3 py-2 font-semibold text-gray-700">Mata Pelajaran</th>
                                    <th class="text-center px-3 py-2 font-semibold text-gray-700">Pengetahuan</th>
                                    <th class="text-center px-3 py-2 font-semibold text-gray-700">Keterampilan</th>
                                    <th class="text-center px-3 py-2 font-semibold text-gray-700">Nilai Akhir</th>
                                    <th class="text-center px-3 py-2 font-semibold text-gray-700">Predikat</th>
                                    <th class="text-left px-3 py-2 font-semibold text-gray-700">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($rekapNilai as $idx => $item)
                                    <tr class="even:bg-gray-50">
                                        <td class="text-center px-3 py-2 text-gray-500">{{ $idx + 1 }}</td>
                                        <td class="px-3 py-2 font-medium text-gray-900">{{ $item->mataPelajaran?->nama ?? '-' }}</td>
                                        <td class="text-center px-3 py-2 text-gray-700">{{ $item->nilai_pengetahuan ?? '-' }}</td>
                                        <td class="text-center px-3 py-2 text-gray-700">{{ $item->nilai_keterampilan ?? '-' }}</td>
                                        <td class="text-center px-3 py-2 text-gray-700 font-semibold">{{ $item->nilai_akhir ?? '-' }}</td>
                                        <td class="text-center px-3 py-2">
                                            @if ($item->predikat ?? false)
                                                <x-chip variant="{{ $item->predikat == 'A' ? 'completed' : ($item->predikat == 'B' ? 'in-progress' : 'not-started') }}" type="status">{{ $item->predikat }}</x-chip>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2 text-gray-600 text-xs">{{ $item->deskripsi ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center px-4 py-8 text-gray-400">Belum ada data nilai.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($rapor->ekstra_kurikuler)
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-700 uppercase mb-3 pb-2 border-b border-gray-200">Ekstrakurikuler</h4>
                        <div class="border border-gray-200 rounded-radius-sm">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200">
                                        <th class="text-center px-3 py-2 font-semibold text-gray-700 w-12">No</th>
                                        <th class="text-left px-3 py-2 font-semibold text-gray-700">Kegiatan</th>
                                        <th class="text-center px-3 py-2 font-semibold text-gray-700">Nilai</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @php $ekskulData = is_string($rapor->ekstra_kurikuler) ? json_decode($rapor->ekstra_kurikuler, true) : $rapor->ekstra_kurikuler; @endphp
                                    @forelse ($ekskulData ?? [] as $idx => $eks)
                                        <tr class="even:bg-gray-50">
                                            <td class="text-center px-3 py-2 text-gray-500">{{ $idx + 1 }}</td>
                                            <td class="px-3 py-2 font-medium text-gray-900">{{ $eks['nama'] ?? '-' }}</td>
                                            <td class="text-center px-3 py-2 text-gray-700">{{ $eks['nilai'] ?? $eks['keterangan'] ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center px-4 py-4 text-gray-400">Tidak ada data ekstrakurikuler.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                @if ($rapor->prestasi)
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-700 uppercase mb-3 pb-2 border-b border-gray-200">Prestasi</h4>
                        <div class="bg-gray-50 rounded-radius-sm p-4">
                            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $rapor->prestasi }}</p>
                        </div>
                    </div>
                @endif

                @if ($rapor->catatan_wali_kelas)
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-700 uppercase mb-3 pb-2 border-b border-gray-200">Catatan Wali Kelas</h4>
                        <div class="bg-gray-50 rounded-radius-sm p-4">
                            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $rapor->catatan_wali_kelas }}</p>
                        </div>
                    </div>
                @endif

                <div class="border-t border-gray-200 pt-4 mt-6">
                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <div>
                            <p>Status: <x-chip variant="{{ $rapor->status === 'Terbit' ? 'completed' : ($rapor->status === 'Final' ? 'in-progress' : 'not-started') }}" type="status">{{ $rapor->status }}</x-chip></p>
                        </div>
                        <div>
                            @if ($rapor->diterbitkan_at)
                                <p>Tanggal Terbit: {{ $rapor->diterbitkan_at->format('d/m/Y') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-8 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between rounded-b-radius-md">
                <a href="{{ route('admin.rapor.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali ke Daftar</a>
                <div class="flex gap-3">
                    @if ($rapor->status === 'Draft')
                        <form action="{{ route('admin.rapor.publish', $rapor) }}" method="POST" onsubmit="return confirm('Terbitkan rapor ini? Rapor yang sudah diterbitkan tidak dapat diedit.')">
                            @csrf
                            <x-button type="submit" variant="primary" size="md">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                Terbitkan Rapor
                            </x-button>
                        </form>
                    @endif
                    @if ($rapor->file_path)
                        <a href="{{ asset('storage/' . $rapor->file_path) }}" target="_blank">
                            <x-button variant="secondary" size="md">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                                </svg>
                                Cetak PDF
                            </x-button>
                        </a>
                    @endif
                </div>
            </div>
        </x-card>
    </div>
@endsection
