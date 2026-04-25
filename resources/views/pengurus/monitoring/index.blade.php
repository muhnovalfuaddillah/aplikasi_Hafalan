@extends('layouts.app')

@section('title', 'Monitoring Hafalan Santri')

@section('content')

@php
    $nilaiMap = [
        100 => ['label' => 'Sangat Baik', 'class' => 'bg-green-100 text-green-700'],
        80  => ['label' => 'Baik',        'class' => 'bg-blue-100 text-blue-700'],
        60  => ['label' => 'Cukup',       'class' => 'bg-amber-100 text-amber-700'],
        40  => ['label' => 'Kurang',      'class' => 'bg-red-100 text-red-700'],
    ];

    function getNilai($nilai, $map) {
        return $map[(int)$nilai] ?? null;
    }
@endphp

<div class="bg-white rounded-xl shadow-lg overflow-hidden">

    {{-- Header --}}
    <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
        <h2 class="text-base font-semibold text-white flex items-center gap-2">
            📊 Monitoring Hafalan Santri
        </h2>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-green-50 border-b border-green-200">
                <tr>
                    <th class="px-4 py-3 text-left">Santri</th>
                    <th class="px-4 py-3 text-left">Hafalan</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-center">Kelancaran</th>
                    <th class="px-4 py-3 text-center">Tajwid</th>
                    <th class="px-4 py-3 text-center">Ketepatan</th>
                    <th class="px-4 py-3 text-left">Catatan</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($monitoring as $item)
                <tr class="hover:bg-green-50">

                    {{-- Santri --}}
                    <td class="px-4 py-3">
                        {{ $item->santri->nama ?? '-' }}
                    </td>

                    {{-- Hafalan --}}
                    <td class="px-4 py-3">
                        Juz {{ $item->juz }} <br>
                        {{ $item->surat }} <br>
                        <small>Ayat {{ $item->ayat_mulai }} - {{ $item->ayat_selesai }}</small>
                    </td>

                    {{-- Tanggal --}}
                    <td class="px-4 py-3">
                        {{ $item->tanggal_setoran ? \Carbon\Carbon::parse($item->tanggal_setoran)->format('d M Y') : '-' }}
                    </td>

                    {{-- Kelancaran --}}
                    <td class="px-4 py-3 text-center">
                        @php $n = getNilai($item->evaluasi?->kelancaran, $nilaiMap) @endphp
                        @if($n)
                            <span class="px-2 py-1 rounded text-xs {{ $n['class'] }}">
                                {{ $n['label'] }}
                            </span>
                        @else
                            -
                        @endif
                    </td>

                    {{-- Tajwid --}}
                    <td class="px-4 py-3 text-center">
                        @php $n = getNilai($item->evaluasi?->tajwid, $nilaiMap) @endphp
                        @if($n)
                            <span class="px-2 py-1 rounded text-xs {{ $n['class'] }}">
                                {{ $n['label'] }}
                            </span>
                        @else
                            -
                        @endif
                    </td>

                    {{-- Ketepatan --}}
                    <td class="px-4 py-3 text-center">
                        @php $n = getNilai($item->evaluasi?->ketepatan, $nilaiMap) @endphp
                        @if($n)
                            <span class="px-2 py-1 rounded text-xs {{ $n['class'] }}">
                                {{ $n['label'] }}
                            </span>
                        @else
                            -
                        @endif
                    </td>

                    {{-- Catatan --}}
                    <td class="px-4 py-3 text-xs text-gray-500">
                        {{ $item->evaluasi?->catatan ?? '-' }}
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-6 text-gray-400">
                        Belum ada data monitoring
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="p-4">
        {{ $monitoring->links() }}
    </div>

</div>

@endsection