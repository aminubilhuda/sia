@extends('layouts.parent')
@section('title', 'Absensi')

@section('content')
<div x-data="{ activeChild: 0 }">
    <div class="flex items-center justify-between mb-4">
        <form method="GET" class="flex items-center gap-2">
            <select name="bulan" onchange="this.form.submit()" class="text-sm border border-gray-300 rounded-radius-md px-3 py-1.5 focus:ring-2 focus:ring-primary focus:border-primary">
                @foreach($bulanList as $val => $label)
                    <option value="{{ $val }}" {{ (int)$bulan === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <select name="tahun" onchange="this.form.submit()" class="text-sm border border-gray-300 rounded-radius-md px-3 py-1.5 focus:ring-2 focus:ring-primary focus:border-primary">
                @for($y = now()->year; $y >= now()->year - 2; $y--)
                    <option value="{{ $y }}" {{ (int)$tahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>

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
            @php $d = $data[$child->id] ?? ['rekap' => [], 'total' => 0]; @endphp
            <div x-show="activeChild === {{ $index }}" x-cloak>
                <div class="grid grid-cols-5 gap-2 mb-4 text-center">
                    @foreach(['Hadir' => 'green', 'Sakit' => 'yellow', 'Izin' => 'blue', 'Alpa' => 'red', 'Terlambat' => 'orange'] as $label => $color)
                        <div class="bg-white rounded-radius-md border border-gray-200 p-2">
                            <p class="text-lg font-bold text-{{ $color }}-600">{{ $d['rekap'][$label] ?? 0 }}</p>
                            <p class="text-[10px] text-gray-500">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>

                <x-card title="Riwayat Absensi {{ $bulanList[(int)$bulan] }} {{ $tahun }}">
                    @if($d['absensi']->isEmpty())
                        <p class="text-gray-500 text-center py-4 text-sm">Belum ada data absensi bulan ini.</p>
                    @else
                        <div class="divide-y divide-gray-100">
                            @foreach($d['absensi']->sortByDesc('tanggal') as $abs)
                                <div class="flex items-center justify-between py-2.5">
                                    <span class="text-sm text-gray-700">{{ $abs->tanggal->isoFormat('DD MMM YYYY') }}</span>
                                    <x-chip variant="{{ $abs->status === 'Hadir' ? 'success' : ($abs->status === 'Sakit' ? 'warning' : ($abs->status === 'Izin' ? 'info' : 'error')) }}">
                                        {{ $abs->status }}
                                    </x-chip>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-card>
            </div>
        @endforeach
    @endif
</div>
@endsection
