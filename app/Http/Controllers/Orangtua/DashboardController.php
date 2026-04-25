<?php

namespace App\Http\Controllers\OrangTua;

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
        $orangTua = $user->orangTua;

        if (!$orangTua) {
            abort(403, 'User bukan orang tua');
        }

        // ambil santri + relasi
        $anak = Santri::with('halaqah')
            ->where('id_orang_tua', $orangTua->id)
            ->get();

        $totalAnak = $anak->count();
        $anakIds = $anak->pluck('id');

        // =========================
        // STATISTIK
        // =========================
        $totalJuz = SetoranHafalan::whereIn('id_santri', $anakIds)
            ->max('juz') ?? 0;

        $setoranBulanIni = SetoranHafalan::whereIn('id_santri', $anakIds)
            ->whereMonth('tanggal_setoran', Carbon::now()->month)
            ->count();

        $rataRataNilai = EvaluasiHafalan::whereHas('setoran', function ($q) use ($anakIds) {
            $q->whereIn('id_santri', $anakIds);
        })->avg('kelancaran') ?? 0;

        $rataRataNilai = round($rataRataNilai);

        // =========================
        // DATA ANAK (FIX ERROR DI SINI)
        // =========================
        $dataAnak = $anak->map(function ($santri) {

            $setoranTerakhir = SetoranHafalan::with('evaluasi')
                ->where('id_santri', $santri->id)
                ->latest()
                ->first();

            $totalJuz = SetoranHafalan::where('id_santri', $santri->id)
                ->max('juz') ?? 0;

            $progress = ($totalJuz / 30) * 100;

            return [
                'id' => $santri->id, // ✅ WAJIB (INI FIX ERROR)
                'nama' => $santri->nama,
                'halaqah' => $santri->halaqah->nama ?? '-',
                'juz' => $totalJuz,
                'progress' => round($progress, 1),
                'terakhir' => optional($setoranTerakhir)->created_at
                    ? $setoranTerakhir->created_at->diffForHumans()
                    : '-',
                'nilai' => optional($setoranTerakhir->evaluasi)->kelancaran ?? '-',
            ];
        });

        // =========================
        // AKTIVITAS
        // =========================
        $aktivitas = SetoranHafalan::with(['santri', 'evaluasi'])
            ->whereIn('id_santri', $anakIds)
            ->latest()
            ->take(5)
            ->get();

        return view('orang-tua.dashboard', compact(
            'totalAnak',
            'totalJuz',
            'setoranBulanIni',
            'rataRataNilai',
            'dataAnak',
            'aktivitas'
        ));
    }

    public function detail($id)
    {
        $user = Auth::user();
        $orangTua = $user->orangTua;

        if (!$orangTua) {
            abort(403);
        }

        $santri = Santri::where('id', $id)
            ->where('id_orang_tua', $orangTua->id)
            ->firstOrFail();

        $setoran = SetoranHafalan::with(['evaluasi', 'pengurus'])
            ->where('id_santri', $santri->id)
            ->latest()
            ->paginate(10);

        $totalJuz = SetoranHafalan::where('id_santri', $santri->id)
            ->max('juz') ?? 0;

        return view('orang-tua.detail-anak', compact(
            'santri',
            'setoran',
            'totalJuz'
        ));
    }
}