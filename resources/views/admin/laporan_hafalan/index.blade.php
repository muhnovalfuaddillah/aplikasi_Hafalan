@extends('layouts.app')

@section('title', 'Laporan Hafalan')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- Header Section --}}
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6 border-l-4 border-green-500">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <div class="bg-green-100 p-2 rounded-lg">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    Data Laporan Hafalan
                </h1>
                <p class="text-gray-600 mt-2">Kelola laporan hafalan Al-Qur'an santri per periode</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('laporan-hafalan.create') }}"
                   class="bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-3 rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200 flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <span class="font-semibold">Tambah Laporan</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-lg mb-6 flex items-start gap-3 shadow-md" x-data="{ show: true }" x-show="show" x-transition>
        <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div class="flex-1">
            <p class="font-semibold">Berhasil!</p>
            <p class="text-sm">{{ session('success') }}</p>
        </div>
        <button @click="show = false" class="text-green-500 hover:text-green-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-lg mb-6 flex items-start gap-3 shadow-md" x-data="{ show: true }" x-show="show" x-transition>
        <svg class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div class="flex-1">
            <p class="font-semibold">Error!</p>
            <p class="text-sm">{{ session('error') }}</p>
        </div>
        <button @click="show = false" class="text-red-500 hover:text-red-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

        {{-- Total Laporan --}}
        <div class="bg-gradient-to-br from-green-600 to-green-800 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-semibold">Total Laporan</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $laporan instanceof \Illuminate\Pagination\LengthAwarePaginator ? $laporan->total() : $laporan->count() }}</h3>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Santri --}}
        <div class="bg-gradient-to-br from-green-500 to-teal-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-semibold">Total Santri</p>
                    <h3 class="text-3xl font-bold mt-2">
                        {{ ($laporan instanceof \Illuminate\Pagination\LengthAwarePaginator ? $laporan->getCollection() : $laporan)->pluck('santri_id')->unique()->count() }}
                    </h3>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Juz --}}
        <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm font-semibold">Total Juz Terkumpul</p>
                    <h3 class="text-3xl font-bold mt-2">
                        {{ ($laporan instanceof \Illuminate\Pagination\LengthAwarePaginator ? $laporan->getCollection() : $laporan)->sum('total_juz') }}
                    </h3>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        {{-- Table Header --}}
        <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Daftar Laporan Hafalan
            </h2>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-green-50 border-b-2 border-green-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-green-800 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-green-800 uppercase tracking-wider">Nama Santri</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-green-800 uppercase tracking-wider">Periode</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-green-800 uppercase tracking-wider">Total Juz</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-green-800 uppercase tracking-wider">Progress</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-green-800 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-green-100">
                    @forelse($laporan as $index => $item)
                    <tr class="hover:bg-green-50 transition-colors duration-150">

                        {{-- No --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">
                            {{ ($laporan instanceof \Illuminate\Pagination\LengthAwarePaginator) ? $laporan->firstItem() + $index : $loop->iteration }}
                        </td>

                        {{-- Nama Santri --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($item->santri->nama ?? '?', 0, 1)) }}
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-semibold text-gray-900">{{ $item->santri->nama ?? '-' }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Periode --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $item->periode->nama_periode ?? '-' }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $item->periode->tahun_ajaran ?? '' }}</p>
                            </div>
                        </td>

                        {{-- Total Juz --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                {{ $item->total_juz }} Juz
                            </span>
                        </td>

                        {{-- Progress Bar --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php $pct = min(100, round(($item->total_juz / 30) * 100)); @endphp
                            <div class="w-32 mx-auto">
                                <div class="flex justify-between text-xs text-gray-500 mb-1">
                                    <span>{{ $pct }}%</span>
                                    <span>30 Juz</span>
                                </div>
                                <div class="w-full bg-green-100 rounded-full h-2">
                                    <div class="h-2 rounded-full transition-all duration-300
                                        {{ $pct >= 100 ? 'bg-green-600' : ($pct >= 50 ? 'bg-green-500' : 'bg-green-400') }}"
                                        style="width: {{ $pct }}%">
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex items-center justify-center gap-2">

                                {{-- Detail --}}
                                <a href="{{ route('laporan-hafalan.show', $item->id) }}"
                                   class="text-green-600 hover:text-green-900 transition-colors duration-150 p-2 hover:bg-green-50 rounded-lg"
                                   title="Detail">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>

                                {{-- Edit --}}
                                <a href="{{ route('laporan-hafalan.edit', $item->id) }}"
                                   class="text-yellow-600 hover:text-yellow-900 transition-colors duration-150 p-2 hover:bg-yellow-50 rounded-lg"
                                   title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>

                                {{-- Hapus --}}
                                <form action="{{ route('laporan-hafalan.destroy', $item->id) }}"
                                      method="POST"
                                      class="inline-block"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini? Data yang dihapus tidak dapat dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:text-red-900 transition-colors duration-150 p-2 hover:bg-red-50 rounded-lg"
                                            title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="bg-green-50 p-6 rounded-full mb-4">
                                    <svg class="w-16 h-16 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-500 text-lg font-medium">Belum ada data laporan hafalan</p>
                                <p class="text-gray-400 text-sm mt-2">Klik tombol "Tambah Laporan" untuk menambahkan data baru</p>
                                <a href="{{ route('laporan-hafalan.create') }}"
                                   class="mt-4 bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-2 rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200">
                                    Tambah Laporan Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($laporan instanceof \Illuminate\Pagination\LengthAwarePaginator && $laporan->hasPages())
        <div class="bg-green-50 px-6 py-4 border-t border-green-200">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-sm text-green-700">
                    Menampilkan
                    <span class="font-semibold text-green-900">{{ $laporan->firstItem() }}</span>
                    sampai
                    <span class="font-semibold text-green-900">{{ $laporan->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-green-900">{{ $laporan->total() }}</span>
                    data
                </div>
                <div>
                    {{ $laporan->links() }}
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

@push('scripts')
<script>
    setTimeout(() => {
        const alerts = document.querySelectorAll('[x-data="{ show: true }"]');
        alerts.forEach(alert => {
            if (alert.__x) alert.__x.$data.show = false;
        });
    }, 5000);
</script>
@endpush
@endsection