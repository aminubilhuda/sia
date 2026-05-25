@extends('layouts.parent')
@section('title', 'Profil')

@section('content')
<div x-data="{ activeChild: 0 }">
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
            <div x-show="activeChild === {{ $index }}" x-cloak>
                <div class="flex justify-center mb-4">
                    <div class="w-24 h-24 rounded-radius-circle bg-primary/10 flex items-center justify-center overflow-hidden">
                        @if($child->foto)
                            <img src="{{ asset('storage/'.$child->foto) }}" alt="{{ $child->nama_lengkap }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-3xl font-bold text-primary">{{ strtoupper(substr($child->nama_lengkap, 0, 1)) }}</span>
                        @endif
                    </div>
                </div>

                <x-card title="Biodata">
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">NISN</span>
                            <span class="font-medium text-gray-800">{{ $child->nisn ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">NIS</span>
                            <span class="font-medium text-gray-800">{{ $child->nis ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Nama Lengkap</span>
                            <span class="font-medium text-gray-800">{{ $child->nama_lengkap }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Jenis Kelamin</span>
                            <span class="font-medium text-gray-800">{{ $child->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tempat, Tgl Lahir</span>
                            <span class="font-medium text-gray-800">{{ $child->tempat_lahir }}, {{ $child->tanggal_lahir?->isoFormat('DD MMM YYYY') ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Agama</span>
                            <span class="font-medium text-gray-800">{{ $child->agama ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kelas</span>
                            <span class="font-medium text-gray-800">{{ $child->kelas?->nama_kelas ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Status</span>
                            <x-chip variant="{{ $child->status === 'Aktif' ? 'success' : 'error' }}">{{ $child->status }}</x-chip>
                        </div>
                    </div>
                </x-card>

                @if($child->alamat)
                    <x-card title="Alamat" class="mt-3">
                        <p class="text-sm text-gray-700">{{ $child->alamat }}</p>
                        @if($child->rt_rw || $child->kelurahan || $child->kecamatan)
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $child->rt_rw ? 'RT/RW '.$child->rt_rw : '' }}{{ $child->kelurahan ? ', '.$child->kelurahan : '' }}{{ $child->kecamatan ? ', '.$child->kecamatan : '' }}
                            </p>
                        @endif
                        <p class="text-xs text-gray-500">{{ $child->kota }}{{ $child->provinsi ? ', '.$child->provinsi : '' }}</p>
                    </x-card>
                @endif

                <div class="mt-3 grid grid-cols-2 gap-3">
                    @foreach($child->orangTua as $ortu)
                        <x-card title="{{ $ortu->hubungan }}">
                            <div class="space-y-1.5 text-sm">
                                <p class="font-medium text-gray-800">{{ $ortu->nama_lengkap }}</p>
                                @if($ortu->telepon)
                                    <p class="text-xs text-gray-500">{{ $ortu->telepon }}</p>
                                @endif
                                @if($ortu->pekerjaan)
                                    <p class="text-xs text-gray-400">{{ $ortu->pekerjaan }}</p>
                                @endif
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection
