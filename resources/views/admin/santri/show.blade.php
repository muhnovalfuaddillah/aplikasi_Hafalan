@extends('layouts.app')

@section('title', 'Detail Santri - ' . $santri->nama)

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- Header Section --}}
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('santri.index') }}" class="text-green-600 hover:text-green-900 transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                        <div class="bg-green-100 p-2 rounded-lg">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        Profil Santri
                    </h1>
                    <p class="text-gray-600 mt-1">Detail informasi lengkap santri</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('santri.edit', $santri->id) }}"
                   class="px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200 flex items-center gap-2 shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Profile Card --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-br from-green-600 to-green-800 p-8 text-center">
                    <div class="w-32 h-32 mx-auto bg-white rounded-full flex items-center justify-center text-green-600 text-5xl font-bold shadow-2xl">
                        {{ strtoupper(substr($santri->nama, 0, 1)) }}
                    </div>
                    <h2 class="text-2xl font-bold text-white mt-4">{{ $santri->nama }}</h2>
                    <p class="text-green-100 mt-2">NIS: {{ $santri->nis }}</p>
                </div>

                <div class="p-6 space-y-4">

                    {{-- Jenis Kelamin --}}
                    <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                        @if($santri->jenis_kelamin === 'L')
                            <div class="bg-teal-100 p-2 rounded-lg">
                                <svg class="w-6 h-6 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Jenis Kelamin</p>
                                <p class="font-semibold text-gray-800">Laki-laki</p>
                            </div>
                        @else
                            <div class="bg-emerald-100 p-2 rounded-lg">
                                <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Jenis Kelamin</p>
                                <p class="font-semibold text-gray-800">Perempuan</p>
                            </div>
                        @endif
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                        <div class="bg-green-100 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Tanggal Lahir</p>
                            <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($santri->tanggal_lahir)->format('d F Y') }}</p>
                            <p class="text-xs text-gray-500 mt-1">Usia: {{ \Carbon\Carbon::parse($santri->tanggal_lahir)->age }} tahun</p>
                        </div>
                    </div>

                    {{-- Halaqah --}}
                    <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                        <div class="bg-lime-100 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Halaqah</p>
                            <p class="font-semibold text-gray-800">
                                @if($santri->halaqah)
                                    {{ $santri->halaqah->nama_halaqah }}
                                @else
                                    <span class="text-gray-400">Belum ditentukan</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    {{-- Orang Tua --}}
                    <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                        <div class="bg-green-100 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Wali/Orang Tua</p>
                            <p class="font-semibold text-gray-800">{{ $santri->orangTua->nama ?? '-' }}</p>
                            @if($santri->orangTua && $santri->orangTua->no_telepon)
                                <p class="text-xs text-gray-500 mt-1">{{ $santri->orangTua->no_telepon }}</p>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Details and Progress --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Statistics Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="bg-gradient-to-br from-green-600 to-green-800 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-semibold">Total Setoran</p>
                            <h3 class="text-3xl font-bold mt-2">{{ $santri->setoranHafalan->count() }}</h3>
                            <p class="text-green-100 text-xs mt-1">Kali</p>
                        </div>
                        <div class="bg-white/20 p-3 rounded-lg">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-500 to-teal-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-semibold">Hafalan Baru</p>
                            <h3 class="text-3xl font-bold mt-2">{{ $santri->setoranHafalan->where('jenis_setoran', 'hafalan_baru')->count() }}</h3>
                            <p class="text-green-100 text-xs mt-1">Setoran</p>
                        </div>
                        <div class="bg-white/20 p-3 rounded-lg">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-emerald-100 text-sm font-semibold">Muraja'ah</p>
                            <h3 class="text-3xl font-bold mt-2">{{ $santri->setoranHafalan->where('jenis_setoran', 'muraja')->count() }}</h3>
                            <p class="text-emerald-100 text-xs mt-1">Setoran</p>
                        </div>
                        <div class="bg-white/20 p-3 rounded-lg">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Recent Activity --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Aktivitas Setoran Terbaru
                    </h2>
                </div>

                <div class="p-6">
                    @if($santri->setoranHafalan->count() > 0)
                        <div class="space-y-4">
                            @foreach($santri->setoranHafalan->take(5) as $setoran)
                            <div class="flex items-start gap-4 p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                                <div class="flex-shrink-0">
                                    @if($setoran->jenis_setoran === 'hafalan_baru')
                                        <div class="bg-green-100 p-2 rounded-lg">
                                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="bg-teal-100 p-2 rounded-lg">
                                            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <h3 class="font-semibold text-gray-800">
                                            {{ $setoran->jenis_setoran === 'hafalan_baru' ? 'Hafalan Baru' : 'Muraja\'ah' }}
                                        </h3>
                                        <span class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($setoran->tanggal_setoran)->format('d/m/Y') }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Surat: <span class="font-medium">{{ $setoran->surat }}</span> |
                                        Ayat: <span class="font-medium">{{ $setoran->ayat_mulai }} - {{ $setoran->ayat_selesai }}</span>
                                    </p>
                                    <div class="flex items-center gap-2 mt-2">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            @if($setoran->nilai >= 90) bg-green-100 text-green-700
                                            @elseif($setoran->nilai >= 75) bg-teal-100 text-teal-700
                                            @elseif($setoran->nilai >= 60) bg-yellow-100 text-yellow-700
                                            @else bg-red-100 text-red-700
                                            @endif">
                                            Nilai: {{ $setoran->nilai }}
                                        </span>
                                        @if($setoran->catatan)
                                            <span class="text-xs text-gray-500">• {{ Str::limit($setoran->catatan, 50) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        @if($santri->setoranHafalan->count() > 5)
                        <div class="mt-4 text-center">
                            <button class="text-green-600 hover:text-green-800 font-semibold text-sm flex items-center gap-1 mx-auto">
                                <span>Lihat Semua Riwayat</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>
                        @endif
                    @else
                        <div class="text-center py-12">
                            <div class="bg-green-50 p-6 rounded-full w-fit mx-auto mb-4">
                                <svg class="w-16 h-16 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <p class="text-gray-500 text-lg font-medium">Belum ada riwayat setoran</p>
                            <p class="text-gray-400 text-sm mt-2">Setoran hafalan akan muncul di sini</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection