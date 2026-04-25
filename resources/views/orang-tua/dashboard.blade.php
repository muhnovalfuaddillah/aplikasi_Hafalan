@extends('layouts.app')

@section('title', 'Dashboard Orang Tua')

@section('content')
<div class="space-y-6">

    {{-- Welcome Header --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-emerald-700 via-green-600 to-teal-600 rounded-2xl shadow-lg p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 400 200" preserveAspectRatio="xMidYMid slice">
                <circle cx="350" cy="50" r="120" fill="white"/>
                <circle cx="50" cy="180" r="80" fill="white"/>
            </svg>
        </div>
        <div class="relative flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <p class="text-emerald-200 text-sm font-medium mb-1 uppercase tracking-widest">Selamat Datang</p>
                <h1 class="text-2xl sm:text-3xl font-bold mb-1">{{ auth()->user()->name }}</h1>
                <p class="text-emerald-100 text-sm sm:text-base">Pantau perkembangan hafalan putra-putri Anda</p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm border border-white/30 rounded-xl px-5 py-3 text-center min-w-[140px]">
                <div class="text-emerald-100 text-xs uppercase font-semibold tracking-wide mb-1">Hari ini</div>
                <div class="text-base sm:text-lg font-bold leading-tight">{{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</div>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="bg-blue-50 p-3 rounded-xl flex-shrink-0">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Anak</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalAnak }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="bg-emerald-50 p-3 rounded-xl flex-shrink-0">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Hafalan</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalJuz }} <span class="text-sm font-semibold text-gray-400">Juz</span></p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="bg-purple-50 p-3 rounded-xl flex-shrink-0">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Setoran Bulan Ini</p>
                <p class="text-2xl font-bold text-gray-800">{{ $setoranBulanIni }}<span class="text-sm font-semibold text-gray-400">x</span></p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="bg-amber-50 p-3 rounded-xl flex-shrink-0">
                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Rata-rata Nilai</p>
                <p class="text-2xl font-bold text-gray-800">{{ $rataRataNilai > 0 ? $rataRataNilai : '-' }}</p>
            </div>
        </div>
    </div>

    {{-- Daftar Anak & Aktivitas --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Daftar Anak --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </span>
                    Daftar Anak
                </h2>
                <span class="text-xs text-gray-400 font-medium">{{ $dataAnak->count() }} anak terdaftar</span>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($dataAnak as $index => $anak)
                    @php
                        $colors = [
                            ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'bar' => 'bg-emerald-500', 'btn' => 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'],
                            ['bg' => 'bg-pink-100', 'text' => 'text-pink-700', 'bar' => 'bg-pink-500', 'btn' => 'bg-pink-50 text-pink-700 hover:bg-pink-100'],
                            ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'bar' => 'bg-blue-500', 'btn' => 'bg-blue-50 text-blue-700 hover:bg-blue-100'],
                            ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'bar' => 'bg-purple-500', 'btn' => 'bg-purple-50 text-purple-700 hover:bg-purple-100'],
                        ];
                        $c = $colors[$index % count($colors)];
                        $initials = collect(explode(' ', $anak['nama']))->take(2)->map(fn($w) => strtoupper($w[0]))->join('');
                    @endphp
                    <div class="p-5 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 {{ $c['bg'] }} rounded-xl flex items-center justify-center flex-shrink-0">
                                    <span class="{{ $c['text'] }} font-bold text-sm">{{ $initials }}</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 text-sm">{{ $anak['nama'] }}</h3>
                                    <p class="text-xs text-gray-500">{{ $anak['halaqah'] }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-full border border-emerald-100">Aktif</span>
                        </div>
                        <div class="space-y-1.5 mb-3">
                            <div class="flex justify-between text-xs text-gray-500">
                                <span>Progress Hafalan</span>
                                <span class="font-semibold text-gray-700">{{ $anak['juz'] }} Juz ({{ $anak['progress'] }}%)</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="{{ $c['bar'] }} h-2 rounded-full transition-all duration-500" style="width: {{ min($anak['progress'], 100) }}%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-gray-400 pt-0.5">
                                <span>Terakhir setoran: {{ $anak['terakhir'] }}</span>
                                <span>Nilai: {{ $anak['nilai'] }}</span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('orang_tua.detail', $anak['id']) }}" class="flex-1 text-center py-1.5 text-xs font-semibold rounded-lg {{ $c['btn'] }} transition">
                                Lihat Detail
                            </a>
                            <a href="{{ route('orang_tua.detail', $anak['id']) }}" class="flex-1 text-center py-1.5 text-xs font-semibold rounded-lg bg-gray-50 text-gray-600 hover:bg-gray-100 transition">
                                Riwayat
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center">
                        <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500">Belum ada data anak</p>
                    </div>
                @endforelse
            </div>
            @if($dataAnak->count() > 3)
            <div class="px-5 py-3 border-t border-gray-100">
                <a href="#" class="block text-center text-sm font-medium text-emerald-600 hover:text-emerald-700 transition">
                    Lihat Semua →
                </a>
            </div>
            @endif
        </div>

        {{-- Aktivitas Terbaru --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    Aktivitas Terbaru
                </h2>
                <span class="text-xs text-gray-400 font-medium">{{ $aktivitas->count() }} aktivitas</span>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($aktivitas as $item)
                    @php
                        $evaluasi = optional($item->evaluasi);
                        $nilai = $evaluasi->kelancaran ?? null;
                        $surah = optional($item->surah)->nama ?? 'Setoran';
                        $ayatMulai = $item->ayat_mulai ?? null;
                        $ayatAkhir = $item->ayat_akhir ?? null;
                        $ayatLabel = ($ayatMulai && $ayatAkhir) ? "ayat {$ayatMulai}-{$ayatAkhir}" : '';
                    @endphp
                    <div class="flex items-start gap-3 p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex-shrink-0 w-9 h-9 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-800 font-medium leading-snug">
                                {{ optional($item->santri)->nama ?? 'Santri' }}
                                <span class="font-normal text-gray-600">melakukan setoran</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $surah }} {{ $ayatLabel }}
                                @if($nilai)
                                    &bull; Nilai: <span class="font-semibold text-emerald-600">{{ $nilai }}</span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $item->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center">
                        <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500">Belum ada aktivitas terbaru</p>
                    </div>
                @endforelse
            </div>
            @if($aktivitas->count() >= 5)
            <div class="px-5 py-3 border-t border-gray-100">
                <a href="#" class="block text-center text-sm font-medium text-blue-600 hover:text-blue-700 transition">
                    Lihat Semua Aktivitas →
                </a>
            </div>
            @endif
        </div>
    </div>

    {{-- Progress Chart + Tips --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Grafik Setoran --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </span>
                    Progress Setoran Bulan Ini
                </h2>
            </div>
            <div class="p-6">
                @php
                    $weeks = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];
                    $weeklyData = $weeklySetoran ?? [0, 0, 0, 0];
                    $maxVal = max(array_merge($weeklyData, [1]));
                @endphp
                <div class="flex items-end justify-around gap-3 h-52">
                    @foreach($weeks as $i => $label)
                        @php $val = $weeklyData[$i] ?? 0; $pct = round(($val / $maxVal) * 100); @endphp
                        <div class="flex flex-col items-center flex-1 h-full justify-end gap-1.5">
                            <span class="text-xs font-bold text-gray-700">{{ $val > 0 ? $val : '' }}</span>
                            <div class="w-full relative rounded-t-lg overflow-hidden bg-purple-50" style="height: {{ max($pct, 4) }}%">
                                <div class="absolute inset-0 bg-gradient-to-t from-purple-600 to-purple-400 rounded-t-lg"></div>
                            </div>
                            <span class="text-xs text-gray-500 font-medium whitespace-nowrap">{{ $label }}</span>
                            <span class="text-xs text-gray-400">{{ $val }}x</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4 text-center">
                        <p class="text-2xl font-bold text-emerald-700">{{ $setoranBulanIni }}</p>
                        <p class="text-xs text-gray-500 mt-1 font-medium">Total Setoran</p>
                    </div>
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-center">
                        <p class="text-2xl font-bold text-blue-700">{{ $rataRataNilai > 0 ? $rataRataNilai : '-' }}</p>
                        <p class="text-xs text-gray-500 mt-1 font-medium">Rata-rata Nilai</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tips --}}
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl border border-amber-100 shadow-sm p-6 flex flex-col">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-800 text-sm">Tips Mendukung Hafalan</h3>
            </div>
            <ul class="space-y-3 flex-1">
                @foreach([
                    'Pastikan anak muraja\'ah (mengulang) hafalan setiap hari minimal 15 menit.',
                    'Berikan motivasi dan apresiasi untuk setiap pencapaian sekecil apapun.',
                    'Ciptakan lingkungan yang tenang dan kondusif saat anak menghafal.',
                    'Pantau kehadiran halaqah anak secara rutin melalui dashboard ini.',
                ] as $tip)
                <li class="flex items-start gap-2.5">
                    <span class="w-5 h-5 bg-emerald-100 rounded-full flex items-center justify-center mt-0.5 flex-shrink-0">
                        <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </span>
                    <span class="text-sm text-gray-700 leading-snug">{{ $tip }}</span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

</div>
@endsection