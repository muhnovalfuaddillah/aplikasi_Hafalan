<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\Halaqah;
use App\Models\Periode;
use App\Models\SetoranHafalan;
use App\Models\EvaluasiHafalan;
use App\Exports\SetoranHafalanExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalSantri   = Santri::count();
        $totalHalaqah  = Halaqah::count();
        $totalPeriode  = Periode::count();
        $totalSetoran  = SetoranHafalan::count();
        $totalEvaluasi = EvaluasiHafalan::count();

        // Setoran hari ini
        $setoranHariIni = SetoranHafalan::whereDate('created_at', now()->toDateString())->count();

        // Rata-rata evaluasi
        $rataKelancaran = EvaluasiHafalan::avg('kelancaran');
        $rataTajwid     = EvaluasiHafalan::avg('tajwid');
        $rataKetepatan  = EvaluasiHafalan::avg('ketepatan');

        // Santri per halaqah
        $santriPerHalaqah = Halaqah::withCount('santri')->get();

        // Laporan per periode
        $laporanPerPeriode = Periode::withCount('laporanHafalan')->get();

        // Santri paling aktif
        $santriAktif = Santri::withCount('setoranHafalan')
            ->orderByDesc('setoran_hafalan_count')
            ->limit(5)
            ->get();

        return view('admin.index', compact(
            'totalSantri',
            'totalHalaqah',
            'totalPeriode',
            'totalSetoran',
            'totalEvaluasi',
            'setoranHariIni',
            'rataKelancaran',
            'rataTajwid',
            'rataKetepatan',
            'santriPerHalaqah',
            'laporanPerPeriode',
            'santriAktif'
        ));
    }
    public function exportSetoran(Request $request)
    {
        $month = $request->query('month');
        $year  = $request->query('year');

        // Validasi (opsional)
        if ($month && ($month < 1 || $month > 12)) {
            return back()->with('error', 'Bulan tidak valid.');
        }

        return Excel::download(new SetoranHafalanExport($month, $year), 'rekap_setoran.xlsx');
    }

    public function exportSetoranPDF(Request $request)
    {
        $month = $request->query('month');
        $year  = $request->query('year');

        // Ambil data dengan filter
        $data = SetoranHafalan::with(['santri', 'pengurus', 'evaluasi'])
            ->when($month, fn($q) => $q->whereMonth('tanggal_setoran', $month))
            ->when($year,  fn($q) => $q->whereYear('tanggal_setoran', $year))
            ->get();

        $pdf = Pdf::loadView('exports.setoran_pdf', compact('data', 'month', 'year'));
        return $pdf->download('rekap_setoran.pdf');
    }
}
