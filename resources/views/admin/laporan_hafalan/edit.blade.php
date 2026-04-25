@extends('layouts.app')

@section('title', 'Edit Laporan Hafalan')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- Header --}}
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <div class="bg-emerald-100 p-2 rounded-lg">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    Edit Laporan Hafalan
                </h1>
                <p class="text-gray-600 mt-2">Perbarui data laporan hafalan Al-Qur'an santri</p>
            </div>
            <a href="{{ route('laporan-hafalan.index') }}"
               class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-5 py-3 rounded-lg transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-lg mb-6 shadow-md">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <p class="font-semibold mb-1">Terdapat kesalahan pada form:</p>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    {{-- Form Card --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        {{-- Card Header --}}
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Formulir Edit Laporan
            </h2>
        </div>

        {{-- Form Body --}}
        <form action="{{ route('laporan-hafalan.update', $laporan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Santri --}}
                <div class="md:col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Santri <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <select name="id_santri"
                                class="w-full pl-10 pr-4 py-3 border @error('id_santri') border-red-400 bg-red-50 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all duration-200 text-sm text-gray-800"
                                required>
                            <option value="" disabled>-- Pilih Santri --</option>
                            @foreach($santri as $s)
                                <option value="{{ $s->id }}" {{ $laporan->id_santri == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('id_santri')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Periode --}}
                <div class="md:col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Periode <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <select name="id_periode"
                                class="w-full pl-10 pr-4 py-3 border @error('id_periode') border-red-400 bg-red-50 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all duration-200 text-sm text-gray-800"
                                required>
                            <option value="" disabled>-- Pilih Periode --</option>
                            @foreach($periode as $p)
                                <option value="{{ $p->id }}" {{ $laporan->id_periode == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_periode }} ({{ $p->tahun_ajaran }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('id_periode')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Total Juz --}}
                <div class="md:col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Total Juz <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <input type="number"
                               name="total_juz"
                               value="{{ old('total_juz', $laporan->total_juz) }}"
                               min="0"
                               max="30"
                               placeholder="0 – 30"
                               class="w-full pl-10 pr-4 py-3 border @error('total_juz') border-red-400 bg-red-50 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all duration-200 text-sm text-gray-800"
                               required>
                    </div>
                    @error('total_juz')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $message }}
                        </p>
                    @enderror

                    {{-- Progress Preview --}}
                    <div class="mt-3" x-data="{ juz: {{ $laporan->total_juz }} }">
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span>Progress Hafalan</span>
                            <span x-text="Math.min(100, Math.round((juz / 30) * 100)) + '%'"></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="h-2.5 rounded-full transition-all duration-300"
                                 :class="juz >= 30 ? 'bg-emerald-500' : (juz >= 15 ? 'bg-blue-500' : 'bg-amber-500')"
                                 :style="'width: ' + Math.min(100, Math.round((juz / 30) * 100)) + '%'">
                            </div>
                        </div>
                        <input type="hidden" x-effect="juz = parseFloat(document.querySelector('[name=total_juz]').value) || 0">
                    </div>
                </div>

                {{-- Keterangan --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Keterangan
                    </label>
                    <div class="relative">
                        <textarea name="keterangan"
                                  rows="4"
                                  placeholder="Tambahkan keterangan tambahan (opsional)..."
                                  class="w-full px-4 py-3 border @error('keterangan') border-red-400 bg-red-50 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all duration-200 text-sm text-gray-800 resize-none">{{ old('keterangan', $laporan->keterangan) }}</textarea>
                    </div>
                    @error('keterangan')
                        <p class="mt-1 text-xs text-red-500 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            {{-- Form Footer --}}
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-end gap-3">
                <a href="{{ route('laporan-hafalan.index') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white border border-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg hover:bg-gray-100 transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Batal
                </a>
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white font-semibold px-6 py-3 rounded-lg shadow-lg hover:shadow-xl transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Update Laporan
                </button>
            </div>

        </form>
    </div>
</div>

@push('scripts')
<script>
    // Live update progress bar when total_juz input changes
    const juzInput = document.querySelector('[name="total_juz"]');
    if (juzInput) {
        juzInput.addEventListener('input', function () {
            const alpineEl = this.closest('[x-data]');
            if (alpineEl && alpineEl.__x) {
                alpineEl.__x.$data.juz = parseFloat(this.value) || 0;
            }
        });
    }
</script>
@endpush
@endsection