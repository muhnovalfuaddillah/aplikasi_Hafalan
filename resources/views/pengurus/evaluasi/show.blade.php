@extends('layouts.app')

@section('title', 'Detail Evaluasi')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl shadow mb-6 border-l-4 border-green-500">
        <h1 class="text-2xl font-bold text-gray-800">Detail Evaluasi Hafalan</h1>
        <p class="text-gray-600 text-sm">Informasi penilaian setoran santri</p>
    </div>

    {{-- Detail Setoran --}}
    <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h2 class="font-semibold text-lg text-gray-700 mb-4">📖 Data Setoran</h2>

        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <p><strong>Santri:</strong> {{ $evaluasi->setoran->santri->nama }}</p>
            <p><strong>Juz:</strong> {{ $evaluasi->setoran->juz }}</p>
            <p><strong>Surat:</strong> {{ $evaluasi->setoran->surat }}</p>
            <p><strong>Ayat:</strong> {{ $evaluasi->setoran->ayat_mulai }} - {{ $evaluasi->setoran->ayat_selesai }}</p>
            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($evaluasi->setoran->tanggal_setoran)->format('d/m/Y') }}</p>
        </div>
    </div>

    {{-- Hasil Evaluasi --}}
    <div class="bg-white p-6 rounded-xl shadow">

        <h2 class="font-semibold text-lg text-gray-700 mb-6">📝 Hasil Evaluasi</h2>

        @php
            $nilai = $evaluasi->nilai;
            $kelancaran = $evaluasi->kelancaran;

            // ✅ STATUS BERDASARKAN KELANCARAN
            if ($kelancaran >= 4) {
                $status = 'Sangat Lancar';
                $color = 'green';
            } elseif ($kelancaran == 3) {
                $status = 'Lancar';
                $color = 'blue';
            } elseif ($kelancaran == 2) {
                $status = 'Perlu Bimbingan';
                $color = 'yellow';
            } else {
                $status = 'Perlu Bimbingan Intensif';
                $color = 'red';
            }

            // ✅ TEKS KELANCARAN
            $kelancaranText = match(true) {
                $kelancaran >= 4 => 'Sangat Lancar',
                $kelancaran == 3 => 'Lancar',
                $kelancaran == 2 => 'Kurang Lancar',
                default => 'Tidak Lancar',
            };
        @endphp

        <div class="grid md:grid-cols-2 gap-6">

            {{-- Nilai --}}
            <div>
                <p class="text-sm text-gray-500">Nilai Akhir</p>
                <span class="inline-block mt-1 px-4 py-2 text-lg font-bold text-gray-800 bg-gray-100 rounded-lg">
                    {{ $nilai }}
                </span>
            </div>

            {{-- Status --}}
            <div>
                <p class="text-sm text-gray-500">Status Hafalan</p>
                <span class="inline-block mt-1 px-3 py-1 text-sm font-semibold text-{{ $color }}-700 bg-{{ $color }}-100 rounded-full">
                    {{ $status }}
                </span>
            </div>

            {{-- Kelancaran --}}
            <div>
                <p class="text-sm text-gray-500">Tingkat Kelancaran</p>
                <p class="text-sm font-medium text-gray-800 mt-1">
                    {{ $kelancaranText }} ({{ $kelancaran }}/4)
                </p>
            </div>

        </div>

        {{-- Catatan --}}
        <div class="mt-6">
            <p class="text-sm text-gray-500 mb-1">Catatan Pengurus</p>

            <div class="bg-gray-50 border rounded-lg p-4 text-sm text-gray-700">
                @if($kelancaran >= 3)
                    <span class="text-green-600 font-medium">
                        Hafalan sudah baik, tidak memerlukan bimbingan.
                    </span>
                @else
                    {{ $evaluasi->catatan ?? 'Perlu bimbingan lebih lanjut dari pengurus.' }}
                @endif
            </div>
        </div>

        {{-- Tombol --}}
        <div class="mt-6 flex gap-2">
            <a href="{{ route('pengurus.evaluasi.edit', $evaluasi->id) }}"
               class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                Edit
            </a>

            <a href="{{ route('pengurus.setoran.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                Kembali
            </a>
        </div>

    </div>

</div>
@endsection