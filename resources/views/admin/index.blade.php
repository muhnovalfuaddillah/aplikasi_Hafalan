@extends('layouts.app')

@section('content')
    <div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8"
        style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 40%, #d1fae5 100%);">
        <div class="max-w-7xl mx-auto">

            {{-- HEADER --}}
            <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="p-2 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-lg">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">
                            Dashboard Admin
                        </h1>
                    </div>
                    <p class="text-gray-500 text-sm md:text-base ml-1">
                        Monitoring data hafalan santri dan aktivitas sistem
                    </p>
                </div>

                {{-- TOMBOL DOWNLOAD --}}
                <div class="flex flex-wrap items-center gap-3">
                    {{-- Tombol Download Excel --}}
                    <button id="btn-excel"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm text-white shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0"
                        style="background: linear-gradient(135deg, #16a34a, #15803d);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Download Excel
                    </button>

                    {{-- Tombol Download PDF --}}
                    <button id="btn-pdf"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm text-white shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0"
                        style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Download PDF
                    </button>
                </div>
            </div>

            {{-- KARTU STATISTIK UTAMA --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">

                {{-- Total Santri --}}
                <div
                    class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-green-100">
                    <div class="h-1.5 w-full bg-gradient-to-r from-green-400 to-emerald-500"></div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div
                                class="p-3 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-md group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div class="text-right">
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">●
                                    Aktif</span>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Santri</p>
                        <h3 class="text-4xl font-extrabold text-gray-900">{{ $totalSantri }}</h3>
                    </div>
                </div>

                {{-- Total Halaqah --}}
                <div
                    class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-green-100">
                    <div class="h-1.5 w-full bg-gradient-to-r from-teal-400 to-green-500"></div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div
                                class="p-3 bg-gradient-to-br from-teal-500 to-green-600 rounded-xl shadow-md group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div class="text-right">
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-teal-100 text-teal-700">●
                                    Kelas Aktif</span>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Halaqah</p>
                        <h3 class="text-4xl font-extrabold text-gray-900">{{ $totalHalaqah }}</h3>
                    </div>
                </div>

                {{-- Total Periode --}}
                <div
                    class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-green-100">
                    <div class="h-1.5 w-full bg-gradient-to-r from-emerald-400 to-lime-500"></div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div
                                class="p-3 bg-gradient-to-br from-emerald-500 to-lime-600 rounded-xl shadow-md group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="text-right">
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">●
                                    Tahun Ajaran</span>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Periode</p>
                        <h3 class="text-4xl font-extrabold text-gray-900">{{ $totalPeriode }}</h3>
                    </div>
                </div>

                {{-- Setoran Hari Ini --}}
                <div
                    class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-green-100">
                    <div class="h-1.5 w-full bg-gradient-to-r from-green-500 to-emerald-400"></div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div
                                class="p-3 bg-gradient-to-br from-green-600 to-emerald-500 rounded-xl shadow-md group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="text-right">
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">{{ now()->format('d M Y') }}</span>
                            </div>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Setoran Hari Ini</p>
                        <h3 class="text-4xl font-extrabold text-gray-900">{{ $setoranHariIni }}</h3>
                    </div>
                </div>

            </div>

            {{-- STATISTIK TAMBAHAN --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                {{-- RATA-RATA EVALUASI --}}
                <div class="bg-white rounded-2xl shadow-md border border-green-100 overflow-hidden">
                    <div class="px-6 py-4" style="background: linear-gradient(135deg, #16a34a, #059669);">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            Rata-rata Evaluasi Hafalan
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-5">
                            {{-- Kelancaran --}}
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-semibold text-gray-700">Kelancaran</span>
                                    <span
                                        class="text-sm font-bold text-green-700 bg-green-50 px-3 py-0.5 rounded-full border border-green-200">{{ number_format($rataKelancaran, 2) }}/100</span>
                                </div>
                                <div class="relative w-full bg-green-100 rounded-full h-3 overflow-hidden">
                                    <div class="absolute inset-0 rounded-full transition-all duration-1000 ease-out shadow-sm"
                                        style="width: {{ $rataKelancaran }}%; background: linear-gradient(90deg, #4ade80, #16a34a);">
                                    </div>
                                </div>
                            </div>

                            {{-- Tajwid --}}
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-semibold text-gray-700">Tajwid</span>
                                    <span
                                        class="text-sm font-bold text-emerald-700 bg-emerald-50 px-3 py-0.5 rounded-full border border-emerald-200">{{ number_format($rataTajwid, 2) }}/100</span>
                                </div>
                                <div class="relative w-full bg-emerald-100 rounded-full h-3 overflow-hidden">
                                    <div class="absolute inset-0 rounded-full transition-all duration-1000 ease-out shadow-sm"
                                        style="width: {{ $rataTajwid }}%; background: linear-gradient(90deg, #6ee7b7, #059669);">
                                    </div>
                                </div>
                            </div>

                            {{-- Ketepatan --}}
                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-semibold text-gray-700">Ketepatan</span>
                                    <span
                                        class="text-sm font-bold text-teal-700 bg-teal-50 px-3 py-0.5 rounded-full border border-teal-200">{{ number_format($rataKetepatan, 2) }}/100</span>
                                </div>
                                <div class="relative w-full bg-teal-100 rounded-full h-3 overflow-hidden">
                                    <div class="absolute inset-0 rounded-full transition-all duration-1000 ease-out shadow-sm"
                                        style="width: {{ $rataKetepatan }}%; background: linear-gradient(90deg, #5eead4, #0d9488);">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RINGKASAN SISTEM --}}
                <div class="bg-white rounded-2xl shadow-md border border-green-100 overflow-hidden">
                    <div class="px-6 py-4" style="background: linear-gradient(135deg, #15803d, #166534);">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                            Ringkasan Sistem
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            {{-- Total Setoran --}}
                            <div class="flex items-center justify-between p-4 rounded-xl border border-green-100 hover:shadow-md transition-shadow"
                                style="background: linear-gradient(135deg, #f0fdf4, #dcfce7);">
                                <div class="flex items-center">
                                    <div
                                        class="p-2.5 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg mr-3 shadow-sm">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <span class="text-gray-700 font-semibold">Total Setoran Hafalan</span>
                                </div>
                                <span
                                    class="text-2xl font-extrabold text-green-700">{{ number_format($totalSetoran) }}</span>
                            </div>

                            {{-- Total Evaluasi --}}
                            <div class="flex items-center justify-between p-4 rounded-xl border border-emerald-100 hover:shadow-md transition-shadow"
                                style="background: linear-gradient(135deg, #ecfdf5, #d1fae5);">
                                <div class="flex items-center">
                                    <div
                                        class="p-2.5 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-lg mr-3 shadow-sm">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                        </svg>
                                    </div>
                                    <span class="text-gray-700 font-semibold">Total Evaluasi Hafalan</span>
                                </div>
                                <span
                                    class="text-2xl font-extrabold text-emerald-700">{{ number_format($totalEvaluasi) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- SANTRI PER HALAQAH --}}
            <div class="bg-white rounded-2xl shadow-md border border-green-100 overflow-hidden mb-8">
                <div class="px-6 py-4 flex items-center justify-between"
                    style="background: linear-gradient(135deg, #15803d, #059669);">
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Jumlah Santri per Halaqah
                    </h3>
                    <span class="text-green-200 text-sm font-medium">{{ $santriPerHalaqah->count() }} Halaqah</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-green-100">
                        <thead>
                            <tr style="background: linear-gradient(90deg, #f0fdf4, #dcfce7);">
                                <th class="px-6 py-4 text-left text-xs font-bold text-green-800 uppercase tracking-wider">
                                    Nama Halaqah</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-bold text-green-800 uppercase tracking-wider w-48">
                                    Jumlah Santri</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-green-50">
                            @forelse ($santriPerHalaqah as $index => $halaqah)
                                <tr class="hover:bg-green-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 rounded-xl flex items-center justify-center text-white font-bold shadow-md text-sm"
                                                style="background: linear-gradient(135deg, #16a34a, #059669);">
                                                {{ $index + 1 }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-semibold text-gray-900">
                                                    {{ $halaqah->nama_halaqah }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-green-100 text-green-800 border border-green-200">
                                            <svg class="w-4 h-4 mr-1.5 text-green-600" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                                            </svg>
                                            {{ $halaqah->santri_count }} Santri
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-green-300" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-500">Data belum tersedia</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- GRID BAWAH --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                {{-- LAPORAN PER PERIODE --}}
                <div class="bg-white rounded-2xl shadow-md border border-green-100 overflow-hidden">
                    <div class="px-6 py-4" style="background: linear-gradient(135deg, #14532d, #15803d);">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Laporan Hafalan per Periode
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                            @forelse ($laporanPerPeriode as $periode)
                                <div class="rounded-xl p-4 border border-green-100 hover:shadow-md transition-all hover:border-green-300"
                                    style="background: linear-gradient(135deg, #f0fdf4, #ecfdf5);">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-900 mb-1">{{ $periode->nama_periode }}</h4>
                                            <p class="text-xs text-gray-500 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                {{ $periode->tahun_ajaran }}
                                            </p>
                                        </div>
                                        <div class="ml-4 text-center">
                                            <div class="bg-white rounded-xl px-4 py-2 shadow-sm border border-green-200">
                                                <span
                                                    class="text-xl font-extrabold text-green-700">{{ $periode->laporan_hafalan_count }}</span>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-1">laporan</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <svg class="mx-auto h-12 w-12 text-green-200" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-500">Belum ada laporan</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- SANTRI PALING AKTIF --}}
                <div class="bg-white rounded-2xl shadow-md border border-green-100 overflow-hidden">
                    <div class="px-6 py-4" style="background: linear-gradient(135deg, #166534, #15803d);">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                            Santri Paling Aktif Setoran
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                            @forelse ($santriAktif as $index => $santri)
                                <div class="rounded-xl p-4 border border-green-100 hover:shadow-md transition-all hover:border-green-300"
                                    style="background: linear-gradient(135deg, #f0fdf4, #dcfce7);">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <div class="h-11 w-11 rounded-full flex items-center justify-center text-white font-extrabold text-base shadow-md"
                                                style="background: linear-gradient(135deg, #16a34a, #15803d);">
                                                {{ $index + 1 }}
                                            </div>
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <h4 class="font-bold text-gray-900">{{ $santri->nama }}</h4>
                                            <p class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <span
                                                    class="font-semibold text-green-700">{{ $santri->setoran_hafalan_count }}</span>
                                                <span>setoran hafalan</span>
                                            </p>
                                        </div>
                                        @if ($index === 0)
                                            <div class="ml-2">
                                                <svg class="w-8 h-8 text-yellow-400 drop-shadow-sm" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            </div>
                                        @elseif($index === 1)
                                            <div class="ml-2">
                                                <svg class="w-7 h-7 text-gray-400 drop-shadow-sm" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            </div>
                                        @elseif($index === 2)
                                            <div class="ml-2">
                                                <svg class="w-6 h-6 text-amber-600 drop-shadow-sm" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <svg class="mx-auto h-12 w-12 text-green-200" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-500">Data belum tersedia</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
<!-- Modal untuk pilih bulan & tahun - ditempatkan di luar konten utama -->
<div id="exportModal" class="fixed inset-0 bg-gray-900/50 flex items-center justify-center z-[9999] hidden">
    <div class="bg-white rounded-2xl shadow-2xl w-[90%] max-w-md p-6 transform transition-all scale-95">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Pilih Periode</h3>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                <select id="modalMonth"
                    class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}">
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                <select id="modalYear"
                    class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500">
                    @for ($y = now()->year; $y >= 2020; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-6">
            <button id="cancelModalBtn"
                class="px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100 transition">Batal</button>
            <button id="confirmModalBtn"
                class="px-5 py-2 rounded-lg text-white font-semibold bg-green-600 hover:bg-green-700 transition">Download</button>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('exportModal');
        const monthSelect = document.getElementById('modalMonth');
        const yearSelect = document.getElementById('modalYear');
        const cancelBtn = document.getElementById('cancelModalBtn');
        const confirmBtn = document.getElementById('confirmModalBtn');
        const btnExcel = document.getElementById('btn-excel');
        const btnPdf = document.getElementById('btn-pdf');

        if (!modal || !monthSelect || !yearSelect || !cancelBtn || !confirmBtn || !btnExcel || !btnPdf) {
            console.error('Elemen modal/tombol tidak ditemukan!');
            return;
        }

        let activeType = null; // 'excel' atau 'pdf'

        const showModal = (type) => {
            activeType = type;
            modal.classList.remove('hidden');
            // Animasi scaling (opsional)
            const modalContent = modal.querySelector('.bg-white');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');
        };

        const hideModal = () => {
            modal.classList.add('hidden');
            activeType = null;
        };

        const download = () => {
            const month = monthSelect.value;
            const year = yearSelect.value;
            if (!month || !year) return;

            let url = '';
            if (activeType === 'excel') {
                url = "{{ route('admin.export.setoran') }}" + `?month=${month}&year=${year}`;
            } else if (activeType === 'pdf') {
                url = "{{ route('admin.export.setoran.pdf') }}" + `?month=${month}&year=${year}`;
            } else {
                return;
            }
            window.location.href = url;
            hideModal();
        };

        btnExcel.addEventListener('click', () => showModal('excel'));
        btnPdf.addEventListener('click', () => showModal('pdf'));
        cancelBtn.addEventListener('click', hideModal);
        confirmBtn.addEventListener('click', download);

        // Tutup modal jika klik di luar area modal
        modal.addEventListener('click', (e) => {
            if (e.target === modal) hideModal();
        });
    });
</script>
