@extends('layouts.app')

@section('title', 'Detail Setoran Hafalan')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- Header Section --}}
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    Detail Setoran Hafalan
                </h1>
                <p class="text-gray-600 mt-2">Informasi lengkap setoran dan evaluasi hafalan</p>
            </div>
            <div>
                <a href="{{ route('setoran.index') }}"
                   class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-200 transition-all duration-200 flex items-center gap-2 font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Card Informasi Setoran --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Informasi Setoran
                </h2>
            </div>

            <div class="p-6 space-y-4">

                {{-- Santri --}}
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                    <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                        {{ strtoupper(substr($setoran->santri->nama ?? '?', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Santri</p>
                        <p class="text-gray-900 font-semibold">{{ $setoran->santri->nama ?? '-' }}</p>
                    </div>
                </div>

                {{-- Pengurus --}}
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                    <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                        {{ strtoupper(substr($setoran->pengurus->nama ?? '?', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Pengurus</p>
                        <p class="text-gray-900 font-semibold">{{ $setoran->pengurus->nama ?? '-' }}</p>
                    </div>
                </div>

                {{-- Detail Hafalan --}}
                <div class="grid grid-cols-2 gap-3">

                    <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                        <p class="text-xs text-blue-600 font-medium uppercase tracking-wide mb-1">Juz</p>
                        <span class="text-blue-800 font-bold text-lg">{{ $setoran->juz }}</span>
                    </div>

                    <div class="p-4 bg-purple-50 rounded-lg border border-purple-100">
                        <p class="text-xs text-purple-600 font-medium uppercase tracking-wide mb-1">Surat</p>
                        <span class="text-purple-800 font-bold">{{ $setoran->surat }}</span>
                    </div>

                    <div class="p-4 bg-green-50 rounded-lg border border-green-100">
                        <p class="text-xs text-green-600 font-medium uppercase tracking-wide mb-1">Ayat</p>
                        <span class="text-green-800 font-bold">{{ $setoran->ayat_mulai }} – {{ $setoran->ayat_selesai }}</span>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wide mb-1">Tanggal</p>
                        <span class="text-gray-800 font-semibold text-sm">
                            {{ \Carbon\Carbon::parse($setoran->tanggal_setoran)->format('d M Y') }}
                        </span>
                    </div>
                </div>

                {{-- Tombol Aksi Setoran --}}
                @if(!$setoran->evaluasi)
                <div class="pt-2">
                    <a href="{{ route('setoran.edit', $setoran->id) }}"
                       class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white px-4 py-3 rounded-lg hover:from-yellow-600 hover:to-yellow-700 transition-all duration-200 font-semibold shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Setoran
                    </a>
                </div>
                @endif

            </div>
        </div>

        {{-- Card Evaluasi --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Evaluasi Hafalan
                </h2>
            </div>

            <div class="p-6">

                @if($setoran->evaluasi)

                    <div class="space-y-4">

                        {{-- Kelancaran --}}
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold text-gray-700">Kelancaran</span>
                            </div>
                            @php
                                $kelancaran = match($setoran->evaluasi->kelancaran) {
                                    4 => ['label' => 'Sangat Baik', 'class' => 'bg-green-100 text-green-700'],
                                    3 => ['label' => 'Baik',        'class' => 'bg-blue-100 text-blue-700'],
                                    2 => ['label' => 'Cukup',       'class' => 'bg-yellow-100 text-yellow-700'],
                                    1 => ['label' => 'Kurang',      'class' => 'bg-red-100 text-red-700'],
                                    default => ['label' => '-',     'class' => 'bg-gray-100 text-gray-500'],
                                };
                            @endphp
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $kelancaran['class'] }}">
                                {{ $kelancaran['label'] }}
                            </span>
                        </div>

                        {{-- Tajwid --}}
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="bg-purple-100 p-2 rounded-lg">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold text-gray-700">Tajwid</span>
                            </div>
                            @php
                                $tajwid = match($setoran->evaluasi->tajwid) {
                                    4 => ['label' => 'Sangat Baik', 'class' => 'bg-green-100 text-green-700'],
                                    3 => ['label' => 'Baik',        'class' => 'bg-blue-100 text-blue-700'],
                                    2 => ['label' => 'Cukup',       'class' => 'bg-yellow-100 text-yellow-700'],
                                    1 => ['label' => 'Kurang',      'class' => 'bg-red-100 text-red-700'],
                                    default => ['label' => '-',     'class' => 'bg-gray-100 text-gray-500'],
                                };
                            @endphp
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $tajwid['class'] }}">
                                {{ $tajwid['label'] }}
                            </span>
                        </div>

                        {{-- Ketepatan --}}
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="bg-green-100 p-2 rounded-lg">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold text-gray-700">Ketepatan</span>
                            </div>
                            @php
                                $ketepatan = match($setoran->evaluasi->ketepatan) {
                                    3 => ['label' => 'Sangat Tepat',  'class' => 'bg-green-100 text-green-700'],
                                    2 => ['label' => 'Tepat',         'class' => 'bg-blue-100 text-blue-700'],
                                    1 => ['label' => 'Kurang Tepat',  'class' => 'bg-red-100 text-red-700'],
                                    default => ['label' => '-',       'class' => 'bg-gray-100 text-gray-500'],
                                };
                            @endphp
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $ketepatan['class'] }}">
                                {{ $ketepatan['label'] }}
                            </span>
                        </div>

                        {{-- Catatan --}}
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="bg-gray-200 p-2 rounded-lg">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold text-gray-700">Catatan</span>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed pl-11">
                                {{ $setoran->evaluasi->catatan ?? 'Tidak ada catatan.' }}
                            </p>
                        </div>

                        {{-- Tombol Edit Evaluasi --}}
                        <div class="pt-2">
                            <a href="{{ route('evaluasi.edit', $setoran->evaluasi->id) }}"
                               class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-purple-600 to-purple-700 text-white px-4 py-3 rounded-lg hover:from-purple-700 hover:to-purple-800 transition-all duration-200 font-semibold shadow-md hover:shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit Evaluasi
                            </a>
                        </div>

                    </div>

                @else

                    {{-- Belum Ada Evaluasi --}}
                    <div class="flex flex-col items-center justify-center py-10 text-center">
                        <div class="bg-red-50 p-4 rounded-full mb-4">
                            <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-gray-700 font-semibold">Belum Ada Evaluasi</p>
                        <p class="text-gray-400 text-sm mt-1 mb-6">Setoran ini belum dinilai oleh pengurus</p>
                        <a href="{{ route('evaluasi.create', $setoran->id) }}"
                           class="flex items-center gap-2 bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-3 rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200 font-semibold shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Beri Nilai Sekarang
                        </a>
                    </div>

                @endif

            </div>
        </div>

    </div>
</div>
@endsection