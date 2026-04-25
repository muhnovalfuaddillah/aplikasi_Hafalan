<?php

namespace App\Exports;

use App\Models\SetoranHafalan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Carbon;

class SetoranHafalanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $month;
    protected $year;

    public function __construct($month = null, $year = null)
    {
        $this->month = $month;
        $this->year = $year;
    }

    public function collection()
    {
        $query = SetoranHafalan::with(['santri', 'pengurus', 'evaluasi']);

        if ($this->month && $this->year) {
            $query->whereMonth('tanggal_setoran', $this->month)
                  ->whereYear('tanggal_setoran', $this->year);
        } elseif ($this->year) {
            $query->whereYear('tanggal_setoran', $this->year);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID Setoran',
            'Nama Santri',
            'Nama Pengurus',
            'Juz',
            'Surat',
            'Ayat Mulai',
            'Ayat Selesai',
            'Tanggal Setoran',
            'Kelancaran',
            'Tajwid',
            'Ketepatan',
            'Catatan Evaluasi'
        ];
    }

    public function map($setoran): array
    {
        return [
            $setoran->id,
            $setoran->santri ? $setoran->santri->nama : '-',
            $setoran->pengurus ? $setoran->pengurus->nama : '-',
            $setoran->juz,
            $setoran->surat,
            $setoran->ayat_mulai,
            $setoran->ayat_selesai,
            $setoran->tanggal_setoran,
            $setoran->evaluasi ? $setoran->evaluasi->kelancaran : '-',
            $setoran->evaluasi ? $setoran->evaluasi->tajwid : '-',
            $setoran->evaluasi ? $setoran->evaluasi->ketepatan : '-',
            $setoran->evaluasi ? $setoran->evaluasi->catatan : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFDDDDDD']]],
        ];
    }
}