@extends('layouts.app')

@section('title', 'Detail Santri - ' . $santri->nama)

@section('content')
<div class="container mx-auto px-4 py-6">
    
    {{-- Breadcrumb & Back Button --}}
    <div class="mb-6">
        <a href="{{ url()->previous() }}" class="text-green-600 hover:text-green-800 flex items-center gap-2 font-medium transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Profile Card --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-gradient-to-br from-green-600 to-emerald-700 p-6 text-white text-center">
                    <div class="inline-flex items-center justify-center w-24 h-24 bg-white/20 rounded-full border-4 border-white/30 mb-4 shadow-xl">
                        <span class="text-4xl font-bold uppercase">{{ substr($santri->nama, 0, 1) }}</span>
                    </div>
                    <h2 class="text-2xl font-bold">{{ $santri->nama }}</h2>
                    <p class="text-green-100 opacity-90">Santri Hafalan</p>
                </div>
                
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                        <span class="text-gray-500 text-sm">Halaqah</span>
                        <span class="font-semibold text-gray-800">{{ $santri->halaqah->nama_halaqah ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-xl">
                        <span class="text-green-600 text-sm font-medium">Capaian Hafalan</span>
                        <span class="px-3 py-1 bg-green-600 text-white text-xs font-bold rounded-full">
                            {{ $totalJuz }} Juz
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- History Table Card --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Riwayat Setoran
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider font-semibold">
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4 text-center">Juz</th>
                                <th class="px-6 py-4">Surat</th>
                                <th class="px-6 py-4 text-center">Kelancaran</th>
                                <th class="px-6 py-4">Pengurus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($setoran as $item)
                            <tr class="hover:bg-green-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($item->tanggal_setoran)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-md text-xs font-bold">
                                        {{ $item->juz }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                    {{ $item->surat }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $nilai = $item->evaluasi->kelancaran ?? '-';
                                        $color = match($nilai) {
                                            'A' => 'text-green-600',
                                            'B' => 'text-blue-600',
                                            'C' => 'text-yellow-600',
                                            default => 'text-gray-400'
                                        };
                                    @endphp
                                    <span class="text-lg font-bold {{ $color }}">{{ $nilai }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $item->pengurus->nama ?? '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">
                                    Belum ada riwayat setoran.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($setoran->hasPages())
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    {{ $setoran->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection