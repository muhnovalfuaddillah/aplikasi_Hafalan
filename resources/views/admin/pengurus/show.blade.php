@extends('layouts.app')

@section('title', 'Detail Pengurus')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                    <div class="bg-indigo-100 p-2 rounded-xl">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    Detail Pengurus
                </h1>
                <p class="text-gray-500 mt-1 ml-14">Informasi lengkap data ustadz <strong class="text-gray-800">{{ $pengurus->nama }}</strong>.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.pengurus.index') }}" class="bg-white text-gray-700 border border-gray-300 px-6 py-3 rounded-xl hover:bg-gray-50 transition-all duration-200 flex items-center gap-2 font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
                <a href="{{ route('admin.pengurus.edit', $pengurus->id) }}" class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition-all duration-200 flex items-center gap-2 font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit Data
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Profil Pengurus -->
        <div class="lg:col-span-1">
            <!-- Card Profil -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
                <div class="flex flex-col items-center text-center mb-6">
                    <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center text-indigo-600 font-black text-4xl mb-4 shadow-inner">
                        {{ strtoupper(substr($pengurus->nama, 0, 1)) }}
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $pengurus->nama }}</h2>
                    <p class="text-gray-500">Pengurus / Ustadz</p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <div class="bg-indigo-50 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="font-bold text-gray-800">{{ $pengurus->user->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <div class="bg-green-50 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Nomor HP/WhatsApp</p>
                            <p class="font-bold text-gray-800">{{ $pengurus->no_hp ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <div class="bg-blue-50 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Akses Sistem</p>
                            <p class="font-bold text-gray-800">{{ $pengurus->user->role ?? 'pengurus' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <div class="bg-purple-50 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Bergabung Sejak</p>
                            <p class="font-bold text-gray-800">{{ $pengurus->created_at->format('d F Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Statistik Singkat -->
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-3">Statistik Singkat</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-blue-50 p-3 rounded-xl text-center">
                            <p class="text-xs text-blue-600 font-bold">Halaqah</p>
                            <p class="text-xl font-black text-gray-800">{{ $pengurus->halaqah->count() }}</p>
                        </div>
                        <div class="bg-emerald-50 p-3 rounded-xl text-center">
                            <p class="text-xs text-emerald-600 font-bold">Santri</p>
                            <p class="text-xl font-black text-gray-800">
                                {{ $pengurus->halaqah->sum(function($h) { return $h->santri->count(); }) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Halaqah yang Diampu -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Halaqah yang Diampu
                </h3>

                @if($pengurus->halaqah->isEmpty())
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <p class="text-gray-500 font-bold">Belum ada halaqah</p>
                        <p class="text-gray-400 text-sm mt-1">Pengurus ini belum ditugaskan mengampu halaqah</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($pengurus->halaqah as $halaqah)
                            <div class="border border-gray-200 rounded-xl p-4 hover:border-indigo-300 transition">
                                <div class="flex items-start gap-3">
                                    <div class="bg-indigo-50 p-2 rounded-lg">
                                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-gray-800">{{ $halaqah->nama_halaqah }}</h4>
                                        <div class="flex items-center gap-4 mt-2">
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                                </svg>
                                                <span class="text-xs text-gray-500">{{ $halaqah->santri->count() }} santri</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                                </svg>
                                                <span class="text-xs text-gray-500">Dibuat {{ $halaqah->created_at->format('d/m/Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if($halaqah->santri->isNotEmpty())
                                    <div class="mt-3 pt-3 border-t border-gray-100">
                                        <p class="text-xs font-bold text-gray-500 mb-2">Daftar Santri:</p>
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($halaqah->santri->take(5) as $santri)
                                                <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-lg">
                                                    {{ $santri->nama }}
                                                </span>
                                            @endforeach
                                            @if($halaqah->santri->count() > 5)
                                                <span class="px-2 py-1 bg-gray-200 text-gray-600 text-xs rounded-lg">
                                                    +{{ $halaqah->santri->count() - 5 }} lainnya
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Aktivitas dan Setoran Hafalan -->
        <div class="lg:col-span-2">
            <!-- Setoran Hafalan Terbaru -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Riwayat Setoran Hafalan
                    </h3>
                    <span class="text-xs font-bold px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full">
                        {{ $pengurus->setoranHafalan->count() }} setoran
                    </span>
                </div>

                @if($pengurus->setoranHafalan->isEmpty())
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-gray-500 font-bold">Belum ada riwayat setoran</p>
                        <p class="text-gray-400 text-sm mt-1">Pengurus ini belum mencatat setoran hafalan</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50/50 text-gray-500 text-xs uppercase font-bold border-b border-gray-100">
                                <tr>
                                    <th class="px-4 py-3">Tanggal</th>
                                    <th class="px-4 py-3">Santri</th>
                                    <th class="px-4 py-3">Surat</th>
                                    <th class="px-4 py-3">Ayat</th>
                                    <th class="px-4 py-3 text-center">Nilai</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-sm">
                                @foreach($pengurus->setoranHafalan->take(10) as $setoran)
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-4 py-3">
                                            <div class="font-mono text-xs text-gray-400">
                                                {{ $setoran->created_at->format('d/m/Y') }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                <div class="w-6 h-6 rounded-md bg-indigo-50 flex items-center justify-center text-indigo-600 text-xs font-bold">
                                                    {{ strtoupper(substr($setoran->santri->nama, 0, 1)) }}
                                                </div>
                                                <span class="font-medium text-gray-800">{{ $setoran->santri->nama }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="font-bold text-gray-800">{{ $setoran->surat }}</span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="text-gray-600">{{ $setoran->ayat_awal }} - {{ $setoran->ayat_akhir }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @php
                                                $scoreColor = $setoran->nilai >= 80 ? 'emerald' : ($setoran->nilai >= 60 ? 'amber' : 'red');
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-{{ $scoreColor }}-100 text-{{ $scoreColor }}-800">
                                                {{ $setoran->nilai }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($pengurus->setoranHafalan->count() > 10)
                        <div class="mt-4 text-center">
                            <a href="#" class="text-indigo-600 hover:text-indigo-800 text-sm font-bold flex items-center justify-center gap-1">
                                <span>Tampilkan semua {{ $pengurus->setoranHafalan->count() }} setoran</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Informasi Lainnya -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Statistik Setoran -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                        </svg>
                        Statistik Setoran
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-bold text-gray-600">Setoran Bulan Ini</span>
                                <span class="text-sm font-black text-gray-800">
                                    {{ $pengurus->setoranHafalan->where('created_at', '>=', now()->startOfMonth())->count() }}
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                @php
                                    $monthlyCount = $pengurus->setoranHafalan->where('created_at', '>=', now()->startOfMonth())->count();
                                    $percentage = min($monthlyCount * 10, 100);
                                @endphp
                                <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-bold text-gray-600">Setoran Minggu Ini</span>
                                <span class="text-sm font-black text-gray-800">
                                    {{ $pengurus->setoranHafalan->where('created_at', '>=', now()->startOfWeek())->count() }}
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                @php
                                    $weeklyCount = $pengurus->setoranHafalan->where('created_at', '>=', now()->startOfWeek())->count();
                                    $percentage = min($weeklyCount * 20, 100);
                                @endphp
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-bold text-gray-600">Rata-rata Nilai</span>
                                <span class="text-sm font-black text-gray-800">
                                    {{ number_format($pengurus->setoranHafalan->avg('nilai') ?? 0, 1) }}
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                @php
                                    $avgScore = $pengurus->setoranHafalan->avg('nilai') ?? 0;
                                    $percentage = min($avgScore, 100);
                                @endphp
                                <div class="bg-emerald-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas Terbaru -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Aktivitas Terbaru
                    </h3>
                    
                    <div class="space-y-4">
                        @php
                            $activities = [
                                ['icon' => '📝', 'text' => 'Terakhir login: ' . ($pengurus->user->last_login_at ? $pengurus->user->last_login_at->format('d M H:i') : 'Belum pernah'), 'time' => ''],
                                ['icon' => '✅', 'text' => 'Setoran terakhir: ' . ($pengurus->setoranHafalan->last() ? $pengurus->setoranHafalan->last()->created_at->format('d M') : 'Belum ada'), 'time' => ''],
                                ['icon' => '📅', 'text' => 'Bergabung: ' . $pengurus->created_at->format('d F Y'), 'time' => ''],
                                ['icon' => '🔄', 'text' => 'Data terakhir diupdate: ' . $pengurus->updated_at->format('d M Y'), 'time' => ''],
                            ];
                        @endphp
                        
                        @foreach($activities as $activity)
                            <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
                                <div class="text-xl">{{ $activity['icon'] }}</div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">{{ $activity['text'] }}</p>
                                    @if($activity['time'])
                                        <p class="text-xs text-gray-500 mt-1">{{ $activity['time'] }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <button onclick="confirmDelete('{{ $pengurus->id }}', '{{ addslashes($pengurus->nama) }}')" 
                                class="w-full px-4 py-2.5 bg-red-50 text-red-700 border border-red-200 rounded-xl hover:bg-red-100 transition flex items-center justify-center gap-2 font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Hapus Pengurus
                        </button>
                        <form id="delete-form-{{ $pengurus->id }}" action="{{ route('admin.pengurus.destroy', $pengurus->id) }}" method="POST" class="hidden">
                            @csrf @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(id, name) {
    Swal.fire({
        title: 'Hapus Data Pengurus?',
        html: `Data <strong>${name}</strong> akan dihapus permanen!<br>
              <small class="text-gray-500">• Akun login juga akan terhapus<br>
              • Semua penugasan halaqah akan dicabut<br>
              • Riwayat setoran tetap tersimpan</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus Sekarang',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    });
}
</script>
@endsection