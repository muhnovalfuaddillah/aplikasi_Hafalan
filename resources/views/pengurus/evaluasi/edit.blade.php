@extends('layouts.app')

@section('title', 'Edit Evaluasi Hafalan')

@section('content')
    <div class="container mx-auto px-4 py-6">

        {{-- Header --}}
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6 border-l-4 border-green-500">
            <div class="flex items-center gap-4">
                <a href="{{ route('pengurus.evaluasi.show', $evaluasi->id) }}"
                    class="text-green-600 hover:text-green-900 transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                        <div class="bg-green-100 p-2 rounded-lg">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                        </div>
                        Edit Evaluasi Hafalan
                    </h1>
                    <p class="text-gray-600 mt-1">Perbarui penilaian setoran hafalan: <span
                            class="font-semibold text-green-700">{{ $evaluasi->setoran->santri->nama }}</span></p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Info Setoran --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-br from-green-600 to-green-800 p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-white/20 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-white">{{ $evaluasi->setoran->santri->nama }}</h2>
                        <p class="text-green-100 text-sm mt-1">{{ $evaluasi->setoran->surat }}</p>
                    </div>

                    <div class="p-6 space-y-3">

                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                            <div class="bg-green-100 p-2 rounded-lg flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Nama Santri</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $evaluasi->setoran->santri->nama }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                            <div class="bg-green-100 p-2 rounded-lg flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Juz</p>
                                <p class="text-sm font-semibold text-gray-800">Juz {{ $evaluasi->setoran->juz }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                            <div class="bg-teal-100 p-2 rounded-lg flex-shrink-0">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Surat</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $evaluasi->setoran->surat }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                            <div class="bg-emerald-100 p-2 rounded-lg flex-shrink-0">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Ayat</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $evaluasi->setoran->ayat_mulai }} –
                                    {{ $evaluasi->setoran->ayat_selesai }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg">
                            <div class="bg-green-100 p-2 rounded-lg flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Tanggal</p>
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ \Carbon\Carbon::parse($evaluasi->setoran->tanggal_setoran)->format('d M Y') }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Form Edit Evaluasi --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">

                    {{-- Form Header --}}
                    <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                            Formulir Edit Penilaian
                        </h2>
                    </div>

                    <form action="{{ route('pengurus.evaluasi.update', $evaluasi->id) }}" method="POST" class="p-6">
                        @csrf
                        @method('PUT')

                        <div class="space-y-5">

                            {{-- Kelancaran --}}
                            <div>
                                <label for="kelancaran" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Kelancaran <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3">
                                            </path>
                                        </svg>
                                    </div>
                                    <select name="kelancaran" id="kelancaran" required
                                        class="pl-10 w-full px-4 py-3 border @error('kelancaran') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                        <option value="">-- Pilih Nilai --</option>
                                        <option value="100" {{ old('kelancaran') == '100' ? 'selected' : '' }}>Sangat
                                            Baik (100)</option>
                                        <option value="80" {{ old('kelancaran') == '80' ? 'selected' : '' }}>Baik
                                            (80)</option>
                                        <option value="60" {{ old('kelancaran') == '60' ? 'selected' : '' }}>Cukup
                                            (60)</option>
                                        <option value="40" {{ old('kelancaran') == '40' ? 'selected' : '' }}>Kurang
                                            (40)</option>
                                    </select>
                                </div>
                                @error('kelancaran')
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

                            {{-- Tajwid --}}
                            <div>
                                <label for="tajwid" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Tajwid <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                            </path>
                                        </svg>
                                    </div>
                                    <select name="tajwid" id="tajwid" required
                                        class="pl-10 w-full px-4 py-3 border @error('tajwid') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                        <option value="100" {{ old('kelancaran') == '100' ? 'selected' : '' }}>Sangat
                                            Baik (100)</option>
                                        <option value="80" {{ old('kelancaran') == '80' ? 'selected' : '' }}>Baik
                                            (80)</option>
                                        <option value="60" {{ old('kelancaran') == '60' ? 'selected' : '' }}>Cukup
                                            (60)</option>
                                        <option value="40" {{ old('kelancaran') == '40' ? 'selected' : '' }}>Kurang
                                            (40)
                                        </option>
                                    </select>
                                </div>
                                @error('tajwid')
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

                            {{-- Ketepatan --}}
                            <div>
                                <label for="ketepatan" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Ketepatan <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <select name="ketepatan" id="ketepatan" required
                                        class="pl-10 w-full px-4 py-3 border @error('ketepatan') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                        <option value="">-- Pilih Nilai --</option>
                                        <option value="100" {{ old('kelancaran') == '100' ? 'selected' : '' }}>Sangat
                                            Baik (100)</option>
                                        <option value="80" {{ old('kelancaran') == '80' ? 'selected' : '' }}>Baik
                                            (80)</option>
                                        <option value="60" {{ old('kelancaran') == '60' ? 'selected' : '' }}>Cukup
                                            (60)</option>
                                        <option value="40" {{ old('kelancaran') == '40' ? 'selected' : '' }}>Kurang
                                            (40)</option>
                                    </select>
                                </div>
                                @error('ketepatan')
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

                            {{-- Catatan --}}
                            <div>
                                <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Catatan Pengurus
                                </label>
                                <textarea name="catatan" id="catatan" rows="4"
                                    class="w-full px-4 py-3 border @error('catatan') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all resize-none"
                                    placeholder="Catatan tambahan (opsional)">{{ old('catatan', $evaluasi->catatan) }}</textarea>
                                @error('catatan')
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

                        {{-- Action Buttons --}}
                        <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-end border-t border-green-100 pt-6">
                            <a href="{{ route('pengurus.setoran.index') }}"
                                class="px-6 py-3 border-2 border-green-300 text-green-700 rounded-lg hover:bg-green-50 transition-all duration-200 font-semibold flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Kembali
                            </a>
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200 font-semibold flex items-center justify-center gap-2 shadow-lg hover:shadow-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Update Evaluasi
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
