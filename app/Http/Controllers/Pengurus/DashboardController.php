<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\EvaluasiHafalan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pengurus = $user->pengurus;

        if (!$pengurus) {
            abort(403, 'User bukan pengurus');
        }

        $halaqah = $pengurus->halaqah;

        // Total santri di halaqah pengurus ini
        $totalSantri = Santri::where('id_halaqah', $halaqah->id)->count();

        // Total setoran oleh pengurus ini
        $totalSetoran = SetoranHafalan::where('id_pengurus', $pengurus->id)->count();

        // Total evaluasi terkait setoran pengurus ini
        $totalEvaluasi = EvaluasiHafalan::whereHas('setoran', function ($q) use ($pengurus) {
            $q->where('id_pengurus', $pengurus->id);
        })->count();

        // Setoran hari ini
        $setoranHariIni = SetoranHafalan::where('id_pengurus', $pengurus->id)
            ->whereDate('tanggal_setoran', Carbon::today())
            ->count();

        // Setoran terbaru (5 data)
        $setoranTerbaru = SetoranHafalan::with('santri')
            ->where('id_pengurus', $pengurus->id)
            ->latest('tanggal_setoran')
            ->take(5)
            ->get();

        // Monitoring (1 setoran terbaru per santri)
        $latestSetoranIds = SetoranHafalan::where('id_pengurus', $pengurus->id)
            ->selectRaw('MAX(id) as id')
            ->groupBy('id_santri')
            ->pluck('id');

        $monitoring = SetoranHafalan::with(['santri', 'evaluasi'])
            ->whereIn('id', $latestSetoranIds)
            ->latest('tanggal_setoran')
            ->take(5)
            ->get();

        // Setoran per minggu (bulan berjalan)
        $setoranPerMinggu = [];
        $startOfMonth = Carbon::now()->startOfMonth();

        for ($minggu = 1; $minggu <= 4; $minggu++) {
            $start = $startOfMonth->copy()->addWeeks($minggu - 1);
            $end   = $start->copy()->addDays(6)->endOfDay();

            // Pastikan tidak melewati akhir bulan
            $endOfMonth = Carbon::now()->endOfMonth();
            if ($end->gt($endOfMonth)) {
                $end = $endOfMonth;
            }

            $setoranPerMinggu[] = [
                'label'  => 'Minggu ' . $minggu,
                'jumlah' => SetoranHafalan::where('id_pengurus', $pengurus->id)
                    ->whereBetween('tanggal_setoran', [$start, $end])
                    ->count(),
            ];
        }

        return view('pengurus.dashboard', compact(
            'totalSantri',
            'totalSetoran',
            'totalEvaluasi',
            'setoranHariIni',
            'setoranTerbaru',
            'monitoring',
            'setoranPerMinggu'
        )); 
    }
}