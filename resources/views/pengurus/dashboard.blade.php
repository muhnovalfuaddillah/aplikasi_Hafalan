@extends('layouts.app')

@section('title', 'Dashboard Pengurus')

@section('content')
<div class="space-y-6">

    {{-- WELCOME HEADER --}}
    <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-lg shadow-lg p-6 sm:p-8 text-white">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl sm:text-3xl font-bold mb-2">Assalamu'alaikum, {{ auth()->user()->name }}</h1>
                <p class="text-green-100 text-sm sm:text-base">Kelola dan pantau setoran hafalan serta evaluasi santri</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                {{-- Tanggal --}}
                <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-lg px-4 py-3 text-center">
                    <div class="text-xs text-green-100 uppercase font-semibold">Hari ini</div>
                    <div class="text-lg sm:text-xl font-bold">{{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</div>
                </div>
                {{-- Download PDF --}}
                <a href="#"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg font-semibold text-sm shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-0.5"
                   style="background: linear-gradient(135deg, #ef4444, #dc2626); color:#fff;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    PDF
                </a>
                {{-- Download Excel --}}
                <a href="#"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg font-semibold text-sm shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-0.5"
                   style="background: linear-gradient(135deg, #166534, #14532d); color:#fff;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Excel
                </a>
            </div>
        </div>
    </div>

    {{-- QUICK STATS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">

        {{-- Total Santri --}}
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-medium mb-1">Total Santri</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalSantri }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Setoran --}}
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-medium mb-1">Total Setoran</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalSetoran }}</p>
                </div>
                <div class="bg-emerald-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Evaluasi --}}
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-medium mb-1">Total Evaluasi</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalEvaluasi }}</p>
                </div>
                <div class="bg-teal-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Setoran Hari Ini --}}
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 font-medium mb-1">Setoran Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $setoranHariIni ?? 0 }}</p>
                </div>
                <div class="bg-lime-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- SETORAN TERBARU & MONITORING --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- SETORAN TERBARU --}}
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-4">
                <h2 class="text-lg font-bold text-white flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Setoran Terbaru
                </h2>
            </div>
            <div class="p-6 space-y-3">
                @forelse($setoranTerbaru as $i => $item)
                <div class="flex items-start space-x-3 pb-3 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                    <div class="flex-shrink-0 h-10 w-10 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-sm"
                         style="background: linear-gradient(135deg, #16a34a, #059669);">
                        {{ $i + 1 }}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">{{ $item->santri->nama }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-1">{{ $item->surat }}</span>
                        </p>
                        <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($item->tanggal_setoran)->translatedFormat('d M Y') }}</p>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">● Setor</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-10">
                    <svg class="mx-auto h-12 w-12 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">Belum ada data setoran.</p>
                </div>
                @endforelse
                <a href="{{ route('pengurus.setoran.index') }}" class="block w-full text-center bg-gray-50 text-gray-700 px-4 py-3 rounded-lg font-medium hover:bg-gray-100 transition mt-2">
                    Lihat Semua Setoran →
                </a>
            </div>
        </div>

        {{-- MONITORING HAFALAN --}}
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-4">
                <h2 class="text-lg font-bold text-white flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Monitoring Hafalan
                </h2>
            </div>
            <div class="p-6 space-y-3">
                @forelse($monitoring as $i => $item)
                <div class="flex items-center justify-between pb-3 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-sm"
                             style="background: linear-gradient(135deg, #059669, #0d9488);">
                            {{ strtoupper(substr($item->santri->nama, 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $item->santri->nama }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">Santri</p>
                        </div>
                    </div>
                    <div>
                        @if($item->evaluasi && $item->evaluasi->kelancaran)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>
                                {{ $item->evaluasi->kelancaran }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 inline-block"></span>
                                Belum Dinilai
                            </span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-10">
                    <svg class="mx-auto h-12 w-12 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">Belum ada data monitoring.</p>
                </div>
                @endforelse
                <a href="{{ route('pengurus.monitoring.index') }}" class="block w-full text-center bg-gray-50 text-gray-700 px-4 py-3 rounded-lg font-medium hover:bg-gray-100 transition mt-2">
                    Lihat Semua Monitoring →
                </a>
            </div>
        </div>

    </div>

    {{-- GRAFIK SETORAN & NAVIGASI CEPAT --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Grafik Setoran Mingguan --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-green-700 to-emerald-600 px-6 py-4">
                <h2 class="text-lg font-bold text-white flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Setoran Bulan Ini (per Minggu)
                </h2>
            </div>
            <div class="p-6">
                <div class="h-52 flex items-end justify-around space-x-2">
                    @php
                        $mingguData = $setoranPerMinggu ?? [
                            ['label' => 'Minggu 1', 'jumlah' => 0],
                            ['label' => 'Minggu 2', 'jumlah' => 0],
                            ['label' => 'Minggu 3', 'jumlah' => 0],
                            ['label' => 'Minggu 4', 'jumlah' => 0],
                        ];
                        $maxVal = max(array_column($mingguData, 'jumlah')) ?: 1;
                    @endphp
                    @foreach($mingguData as $minggu)
                    @php $pct = ($minggu['jumlah'] / $maxVal) * 100; @endphp
                    <div class="flex flex-col items-center flex-1">
                        <span class="text-xs font-bold text-green-700 mb-1">{{ $minggu['jumlah'] }}</span>
                        <div class="w-full rounded-t-lg" style="height: 160px; background: #dcfce7; position: relative;">
                            <div class="absolute bottom-0 w-full rounded-t-lg"
                                 style="height: {{ max($pct, 4) }}%; background: linear-gradient(to top, #15803d, #4ade80);">
                            </div>
                        </div>
                        <span class="text-xs text-gray-600 mt-2 font-medium">{{ $minggu['label'] }}</span>
                        <span class="text-xs text-gray-500">setoran</span>
                    </div>
                    @endforeach
                </div>
                <div class="mt-6 grid grid-cols-2 gap-4 text-center">
                    <div class="bg-green-50 rounded-lg p-4">
                        <p class="text-2xl font-bold text-green-700">{{ $totalSetoran }}</p>
                        <p class="text-xs text-gray-600 mt-1">Total Setoran</p>
                    </div>
                    <div class="bg-emerald-50 rounded-lg p-4">
                        <p class="text-2xl font-bold text-emerald-700">{{ $totalEvaluasi }}</p>
                        <p class="text-xs text-gray-600 mt-1">Total Evaluasi</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigasi Cepat --}}
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-teal-600 to-green-600 px-6 py-4">
                <h2 class="text-lg font-bold text-white flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    Menu Cepat
                </h2>
            </div>
            <div class="p-6 space-y-3">
                <a href="{{ route('pengurus.santri.index') }}"
                   class="flex items-center gap-3 p-4 rounded-xl border border-green-100 hover:border-green-400 hover:shadow-md transition-all duration-200"
                   style="background: linear-gradient(135deg, #f0fdf4, #dcfce7);">
                    <div class="p-2 bg-green-600 rounded-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Daftar Santri</p>
                        <p class="text-xs text-gray-500">Kelola data santri</p>
                    </div>
                </a>

                <a href="{{ route('pengurus.setoran.index') }}"
                   class="flex items-center gap-3 p-4 rounded-xl border border-green-100 hover:border-green-400 hover:shadow-md transition-all duration-200"
                   style="background: linear-gradient(135deg, #f0fdf4, #ecfdf5);">
                    <div class="p-2 bg-emerald-600 rounded-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Input Setoran</p>
                        <p class="text-xs text-gray-500">Catat setoran hafalan</p>
                    </div>
                </a>

                <a href="{{ route('pengurus.monitoring.index') }}"
                   class="flex items-center gap-3 p-4 rounded-xl border border-green-100 hover:border-green-400 hover:shadow-md transition-all duration-200"
                   style="background: linear-gradient(135deg, #f0fdf4, #d1fae5);">
                    <div class="p-2 bg-teal-600 rounded-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Monitoring Progres</p>
                        <p class="text-xs text-gray-500">Pantau hafalan santri</p>
                    </div>
                </a>

                <div class="bg-green-50 rounded-lg p-3 text-center mt-2">
                    <p class="text-xs text-green-800 flex items-center justify-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Setoran dicatat setiap hari aktif
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- TIPS & PANDUAN --}}
    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-lg p-6 shadow-md">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Panduan Pengurus</h3>
                <ul class="text-sm text-gray-700 space-y-1">
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Catat setoran hafalan santri setiap hari agar data selalu terkini
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Lakukan evaluasi rutin untuk memantau perkembangan kelancaran santri
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Download laporan PDF/Excel secara berkala untuk arsip dan pelaporan kepada wali santri
                    </li>
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection