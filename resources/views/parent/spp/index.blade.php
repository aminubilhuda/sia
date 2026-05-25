@extends('layouts.parent')
@section('title', 'SPP')

@section('content')
<div x-data="{ activeChild: 0, uploadTagihan: null, uploadUrl: '{{ route('parent.spp.upload', ['tagihan' => '__ID__']) }}' }">
    @if($children->isEmpty())
        <x-card><p class="text-gray-500 text-center py-8">Belum ada data siswa.</p></x-card>
    @else
        <div class="flex gap-2 overflow-x-auto pb-3 -mx-4 px-4 mb-4">
            @foreach($children as $index => $child)
                <button @click="activeChild = {{ $index }}" :class="activeChild === {{ $index }} ? 'bg-primary text-white shadow-md' : 'bg-white text-gray-600 border border-gray-200'" class="shrink-0 px-4 py-2 rounded-radius-md text-sm font-medium transition-all">
                    {{ $child->nama_lengkap }}
                </button>
            @endforeach
        </div>

        @foreach($children as $index => $child)
            @php $tagihanList = $data[$child->id] ?? collect(); @endphp
            <div x-show="activeChild === {{ $index }}" x-cloak>
                @if($tagihanList->isEmpty())
                    <x-card>
                        <p class="text-gray-500 text-center py-8 text-sm">Belum ada tagihan SPP.</p>
                    </x-card>
                @else
                    <div class="space-y-2">
                        @foreach($tagihanList as $tagihan)
                            @php
                                $bulanNama = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][$tagihan->bulan - 1] ?? $tagihan->bulan;
                                $dibayar = $tagihan->pembayaran->sum('nominal_bayar');
                                $isLunas = $tagihan->status === 'Lunas';
                            @endphp
                            <x-card class="{{ $isLunas ? 'border-l-4 border-l-green-500' : 'border-l-4 border-l-yellow-500' }}">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $bulanNama }} {{ $tagihan->tahun }}</p>
                                        <p class="text-xs text-gray-500">Rp {{ number_format($tagihan->nominal_akhir, 0, ',', '.') }}</p>
                                        @if($dibayar > 0 && !$isLunas)
                                            <p class="text-xs text-yellow-600">Dibayar: Rp {{ number_format($dibayar, 0, ',', '.') }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if($isLunas)
                                            <x-chip variant="success">Lunas</x-chip>
                                        @elseif($dibayar > 0)
                                            <x-chip variant="warning">Sebagian</x-chip>
                                        @else
                                            <x-chip variant="error">Belum Bayar</x-chip>
                                        @endif
                                        @if(!$isLunas)
                                            <button @click="uploadTagihan = {{ $tagihan->id }}; $dispatch('open-modal', 'upload-bukti')" class="inline-flex items-center gap-1 px-3 py-1.5 bg-primary text-white text-xs font-medium rounded-radius-md hover:bg-primary/90 transition-colors">
                                                Upload Bukti
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                @if($tagihan->pembayaran->count() > 0)
                                    <div class="mt-2 pt-2 border-t border-gray-100">
                                        @foreach($tagihan->pembayaran as $bayar)
                                            <div class="flex items-center justify-between text-xs text-gray-500 py-0.5">
                                                <span>{{ $bayar->tanggal_bayar?->isoFormat('DD MMM YYYY') }} — {{ $bayar->metode_bayar }}</span>
                                                <span>Rp {{ number_format($bayar->nominal_bayar, 0, ',', '.') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </x-card>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach

        <x-modal name="upload-bukti" title="Upload Bukti Bayar">
            <form method="POST" :action="uploadUrl.replace('__ID__', uploadTagihan)" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Bukti Transfer</label>
                    <input type="file" name="bukti_bayar" accept="image/*" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-radius-md file:border-0 file:text-sm file:font-medium file:bg-primary file:text-white hover:file:bg-primary/90">
                    <p class="text-xs text-gray-400 mt-1">Format: JPG/PNG, maks 2MB</p>
                </div>
                <div class="flex justify-end gap-2">
                    <x-button variant="ghost" size="sm" type="button" @click="$dispatch('close-modal', 'upload-bukti')">Batal</x-button>
                    <x-button variant="primary" size="sm" type="submit">Upload</x-button>
                </div>
            </form>
        </x-modal>
    @endif
</div>
@endsection
