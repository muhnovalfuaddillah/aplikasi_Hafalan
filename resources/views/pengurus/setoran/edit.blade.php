@extends('layouts.app')

@section('title', 'Edit Setoran')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-6 sm:py-8" x-data="{
        selectedJuz: '{{ old('juz', $setoran->juz) }}',
        selectedSurat: '{{ old('surat', $setoran->surat) }}'
    }">

        {{-- Header --}}
        <div class="mb-6 sm:mb-8">
            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center space-x-3">
                    <a href="{{ route('pengurus.setoran.index') }}" class="text-green-600 hover:text-green-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Edit Setoran Hafalan</h1>
                        <p class="text-sm text-gray-600 mt-1">Perbarui data setoran hafalan: <span
                                class="font-semibold text-green-700">{{ $setoran->santri->nama }}</span></p>
                    </div>
                </div>
            </div>
            {{-- Breadcrumb --}}
            <div class="flex items-center text-sm text-gray-500 space-x-2">
                <a href="#" class="hover:text-green-600">Dashboard</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <a href="{{ route('pengurus.setoran.index') }}" class="hover:text-green-600">Setoran Hafalan</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-green-700 font-medium">Edit Setoran</span>
            </div>
        </div>

        <form action="{{ route('pengurus.setoran.update', $setoran->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Card 1: Informasi Santri & Pengurus --}}
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                    <h2 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Informasi Santri & Pengurus
                    </h2>
                </div>
                <div class="p-6 space-y-5">

                    {{-- Santri --}}
                    <div>
                        <label for="id_santri" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Santri <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <select name="id_santri" id="id_santri" required
                                class="block w-full pl-10 pr-3 py-3 border @error('id_santri') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base">
                                <option value="">-- Pilih Santri --</option>
                                @foreach ($santri as $s)
                                    <option value="{{ $s->id }}"
                                        {{ old('id_santri', $setoran->id_santri) == $s->id ? 'selected' : '' }}>
                                        {{ $s->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('id_santri')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Pengurus --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Pengurus/Musyrif <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <!-- Icon -->
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                                    </path>
                                </svg>
                            </div>

                            <!-- Nama Pengurus (Readonly) -->
                            <input type="text" value="{{ auth()->user()->pengurus->nama }}"
                                class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg bg-gray-100 text-sm sm:text-base"
                                readonly>
                        </div>

                        <!-- Hidden ID (opsional, boleh ada boleh tidak) -->
                        <input type="hidden" name="id_pengurus" value="{{ auth()->user()->pengurus->id }}">
                    </div>

                    {{-- Tanggal Setoran --}}
                    <div>
                        <label for="tanggal_setoran" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Setoran <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <input type="date" name="tanggal_setoran" id="tanggal_setoran" required
                                value="{{ old('tanggal_setoran', \Carbon\Carbon::parse($setoran->tanggal_setoran)->format('Y-m-d')) }}"
                                class="block w-full pl-10 pr-3 py-3 border @error('tanggal_setoran') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base">
                        </div>
                        @error('tanggal_setoran')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Card 2: Detail Hafalan --}}
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-teal-600 px-6 py-4">
                    <h2 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                        Detail Hafalan
                    </h2>
                </div>
                <div class="p-6 space-y-5">

                    {{-- Juz --}}
                    <div>
                        <label for="juz" class="block text-sm font-semibold text-gray-700 mb-2">
                            Juz <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                            </div>
                            <input type="number" name="juz" id="juz" min="1" max="30" required
                                x-model="selectedJuz" value="{{ old('juz', $setoran->juz) }}"
                                class="block w-full pl-10 pr-3 py-3 border @error('juz') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base"
                                placeholder="Masukkan nomor juz (1-30)">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Juz 1 sampai 30</p>
                        @error('juz')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Surat --}}
                    <div>
                        <label for="surat" class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Surat <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                            </div>
                            <select name="surat" id="surat" required x-model="selectedSurat"
                                class="block w-full pl-10 pr-3 py-3 border @error('surat') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base appearance-none">
                                <option value="">-- Pilih Surat --</option>
                                @php
                                    $suratList = [
                                        1 => 'Al-Fatihah',
                                        2 => 'Al-Baqarah',
                                        3 => "Ali 'Imran",
                                        4 => 'An-Nisa',
                                        5 => "Al-Ma'idah",
                                        6 => "Al-An'am",
                                        7 => "Al-A'raf",
                                        8 => 'Al-Anfal',
                                        9 => 'At-Taubah',
                                        10 => 'Yunus',
                                        11 => 'Hud',
                                        12 => 'Yusuf',
                                        13 => "Ar-Ra'd",
                                        14 => 'Ibrahim',
                                        15 => 'Al-Hijr',
                                        16 => 'An-Nahl',
                                        17 => 'Al-Isra',
                                        18 => 'Al-Kahf',
                                        19 => 'Maryam',
                                        20 => 'Ta-Ha',
                                        21 => 'Al-Anbiya',
                                        22 => 'Al-Hajj',
                                        23 => "Al-Mu'minun",
                                        24 => 'An-Nur',
                                        25 => 'Al-Furqan',
                                        26 => "Ash-Shu'ara",
                                        27 => 'An-Naml',
                                        28 => 'Al-Qasas',
                                        29 => 'Al-Ankabut',
                                        30 => 'Ar-Rum',
                                        31 => 'Luqman',
                                        32 => 'As-Sajdah',
                                        33 => 'Al-Ahzab',
                                        34 => 'Saba',
                                        35 => 'Fatir',
                                        36 => 'Ya-Sin',
                                        37 => 'As-Saffat',
                                        38 => 'Sad',
                                        39 => 'Az-Zumar',
                                        40 => 'Ghafir',
                                        41 => 'Fussilat',
                                        42 => 'Ash-Shura',
                                        43 => 'Az-Zukhruf',
                                        44 => 'Ad-Dukhan',
                                        45 => 'Al-Jathiyah',
                                        46 => 'Al-Ahqaf',
                                        47 => 'Muhammad',
                                        48 => 'Al-Fath',
                                        49 => 'Al-Hujurat',
                                        50 => 'Qaf',
                                        51 => 'Adh-Dhariyat',
                                        52 => 'At-Tur',
                                        53 => 'An-Najm',
                                        54 => 'Al-Qamar',
                                        55 => 'Ar-Rahman',
                                        56 => "Al-Waqi'ah",
                                        57 => 'Al-Hadid',
                                        58 => 'Al-Mujadila',
                                        59 => 'Al-Hashr',
                                        60 => 'Al-Mumtahanah',
                                        61 => 'As-Saff',
                                        62 => "Al-Jumu'ah",
                                        63 => 'Al-Munafiqun',
                                        64 => 'At-Taghabun',
                                        65 => 'At-Talaq',
                                        66 => 'At-Tahrim',
                                        67 => 'Al-Mulk',
                                        68 => 'Al-Qalam',
                                        69 => 'Al-Haqqah',
                                        70 => "Al-Ma'arij",
                                        71 => 'Nuh',
                                        72 => 'Al-Jinn',
                                        73 => 'Al-Muzzammil',
                                        74 => 'Al-Muddaththir',
                                        75 => 'Al-Qiyamah',
                                        76 => 'Al-Insan',
                                        77 => 'Al-Mursalat',
                                        78 => 'An-Naba',
                                        79 => "An-Nazi'at",
                                        80 => 'Abasa',
                                        81 => 'At-Takwir',
                                        82 => 'Al-Infitar',
                                        83 => 'Al-Mutaffifin',
                                        84 => 'Al-Inshiqaq',
                                        85 => 'Al-Buruj',
                                        86 => 'At-Tariq',
                                        87 => "Al-A'la",
                                        88 => 'Al-Ghashiyah',
                                        89 => 'Al-Fajr',
                                        90 => 'Al-Balad',
                                        91 => 'Ash-Shams',
                                        92 => 'Al-Lail',
                                        93 => 'Ad-Duha',
                                        94 => 'Ash-Sharh',
                                        95 => 'At-Tin',
                                        96 => 'Al-Alaq',
                                        97 => 'Al-Qadr',
                                        98 => 'Al-Bayyinah',
                                        99 => 'Az-Zalzalah',
                                        100 => 'Al-Adiyat',
                                        101 => "Al-Qari'ah",
                                        102 => 'At-Takathur',
                                        103 => 'Al-Asr',
                                        104 => 'Al-Humazah',
                                        105 => 'Al-Fil',
                                        106 => 'Quraysh',
                                        107 => "Al-Ma'un",
                                        108 => 'Al-Kawthar',
                                        109 => 'Al-Kafirun',
                                        110 => 'An-Nasr',
                                        111 => 'Al-Masad',
                                        112 => 'Al-Ikhlas',
                                        113 => 'Al-Falaq',
                                        114 => 'An-Nas',
                                    ];
                                @endphp
                                @foreach ($suratList as $no => $nama)
                                    <option value="{{ $nama }}"
                                        {{ old('surat', $setoran->surat) == $nama ? 'selected' : '' }}>
                                        {{ $no }}. {{ $nama }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                        @error('surat')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Range Ayat --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- Ayat Mulai --}}
                        <div>
                            <label for="ayat_mulai" class="block text-sm font-semibold text-gray-700 mb-2">
                                Ayat Mulai <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>
                                <input type="number" name="ayat_mulai" id="ayat_mulai" min="1" required
                                    value="{{ old('ayat_mulai', $setoran->ayat_mulai) }}"
                                    class="block w-full pl-10 pr-3 py-3 border @error('ayat_mulai') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base"
                                    placeholder="Contoh: 1">
                            </div>
                            @error('ayat_mulai')
                                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Ayat Selesai --}}
                        <div>
                            <label for="ayat_selesai" class="block text-sm font-semibold text-gray-700 mb-2">
                                Ayat Selesai <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>
                                <input type="number" name="ayat_selesai" id="ayat_selesai" min="1" required
                                    value="{{ old('ayat_selesai', $setoran->ayat_selesai) }}"
                                    class="block w-full pl-10 pr-3 py-3 border @error('ayat_selesai') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base"
                                    placeholder="Contoh: 5">
                            </div>
                            @error('ayat_selesai')
                                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>

                    {{-- Info Bantuan --}}
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-green-600 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="text-sm text-green-800">
                                <p class="font-semibold mb-1">Petunjuk Pengisian:</p>
                                <ul class="list-disc list-inside space-y-1 text-xs">
                                    <li>Pastikan semua data terisi dengan benar</li>
                                    <li>Ayat mulai harus lebih kecil atau sama dengan ayat selesai</li>
                                    <li>Pilih surat sesuai dengan hafalan yang disetorkan</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex flex-col sm:flex-row justify-end gap-3">
                    <a href="{{ route('setoran.index') }}"
                        class="inline-flex items-center justify-center px-6 py-3 border-2 border-green-300 text-green-700 rounded-lg font-semibold hover:bg-green-50 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-lg hover:from-green-700 hover:to-green-800 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Update Setoran
                    </button>
                </div>
            </div>

        </form>
    </div>

    @push('scripts')
        <script>
            document.getElementById('ayat_selesai').addEventListener('change', function() {
                const ayatMulai = parseInt(document.getElementById('ayat_mulai').value);
                const ayatSelesai = parseInt(this.value);
                if (ayatSelesai < ayatMulai) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian!',
                        text: 'Ayat selesai tidak boleh lebih kecil dari ayat mulai',
                        confirmButtonColor: '#16a34a',
                    });
                    this.value = '';
                }
            });
        </script>
    @endpush
@endsection
