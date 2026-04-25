@extends('layouts.app')

@section('title', 'Detail Laporan Hafalan')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- Header --}}
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <div class="bg-emerald-100 p-2 rounded-lg">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    Detail Laporan Hafalan
                </h1>
                <p class="text-gray-600 mt-2">Informasi lengkap laporan hafalan Al-Qur'an santri</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('laporan-hafalan.edit', $laporan->id) }}"
                   class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-5 py-3 rounded-lg transition-all duration-200 shadow hover:shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </a>
                <a href="{{ route('laporan-hafalan.index') }}"
                   class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-5 py-3 rounded-lg transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Santri Profile Card --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 px-6 py-8 flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center text-white text-3xl font-bold mb-3">
                        {{ strtoupper(substr($laporan->santri->nama ?? '?', 0, 1)) }}
                    </div>
                    <h2 class="text-xl font-bold text-white">{{ $laporan->santri->nama ?? '-' }}</h2>
                    <p class="text-emerald-100 text-sm mt-1">Santri</p>
                </div>

                {{-- Progress Juz --}}
                @php $pct = min(100, round(($laporan->total_juz / 30) * 100)); @endphp
                <div class="p-6">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Progress Hafalan</p>
                    <div class="flex justify-between text-sm font-semibold text-gray-700 mb-2">
                        <span>{{ $laporan->total_juz }} / 30 Juz</span>
                        <span class="{{ $pct >= 100 ? 'text-emerald-600' : ($pct >= 50 ? 'text-blue-600' : 'text-amber-600') }}">
                            {{ $pct }}%
                        </span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="h-3 rounded-full transition-all duration-500
                            {{ $pct >= 100 ? 'bg-emerald-500' : ($pct >= 50 ? 'bg-blue-500' : 'bg-amber-500') }}"
                            style="width: {{ $pct }}%">
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">
                        @if($pct >= 100)
                            🎉 Hafalan sudah lengkap 30 juz!
                        @elseif($pct >= 50)
                            Sudah melewati separuh hafalan
                        @else
                            Terus semangat menghafal!
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Detail Info Card --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">

                {{-- Card Header --}}
                <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Informasi Laporan
                    </h2>
                </div>

                <div class="divide-y divide-gray-100">

                    {{-- Nama Santri --}}
                    <div class="px-6 py-4 flex items-start gap-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Santri</p>
                            <p class="text-base font-semibold text-gray-800 mt-0.5">{{ $laporan->santri->nama ?? '-' }}</p>
                        </div>
                    </div>

                    {{-- Periode --}}
                    <div class="px-6 py-4 flex items-start gap-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Periode</p>
                            <p class="text-base font-semibold text-gray-800 mt-0.5">{{ $laporan->periode->nama_periode ?? '-' }}</p>
                            <p class="text-sm text-gray-500">{{ $laporan->periode->tahun_ajaran ?? '' }}</p>
                        </div>
                    </div>

                    {{-- Total Juz --}}
                    <div class="px-6 py-4 flex items-start gap-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Juz</p>
                            <div class="flex items-center gap-3 mt-0.5">
                                <p class="text-base font-semibold text-gray-800">{{ $laporan->total_juz }} Juz</p>
                                <span class="px-3 py-0.5 text-xs font-semibold rounded-full
                                    {{ $pct >= 100 ? 'bg-emerald-100 text-emerald-700' : ($pct >= 50 ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $pct }}% dari 30 Juz
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Keterangan --}}
                    <div class="px-6 py-4 flex items-start gap-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Keterangan</p>
                            @if($laporan->keterangan)
                                <p class="text-base text-gray-800 mt-0.5 leading-relaxed">{{ $laporan->keterangan }}</p>
                            @else
                                <p class="text-sm text-gray-400 italic mt-0.5">Tidak ada keterangan</p>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Action Footer --}}
    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 bg-white rounded-xl shadow-lg p-6">
        <p class="text-sm text-gray-500">
            <span class="font-semibold text-gray-700">ID Laporan:</span> #{{ $laporan->id }}
        </p>
        <div class="flex gap-3">
            <a href="{{ route('laporan-hafalan.edit', $laporan->id) }}"
               class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 shadow hover:shadow-md text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Laporan
            </a>

            <form action="{{ route('laporan-hafalan.destroy', $laporan->id) }}"
                  method="POST"
                  class="inline-block"
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini? Data yang dihapus tidak dapat dikembalikan.');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-lg transition-all duration-200 shadow hover:shadow-md text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Hapus Laporan
                </button>
            </form>
        </div>
    </div>

</div>
@endsection