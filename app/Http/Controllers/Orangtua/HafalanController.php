<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HafalanController extends Controller
{
    /**
     * HALAMAN UTAMA HAFALAN ANAK
     */

    public function index()
    {
        $orangTua = Auth::user(); // asumsi login sebagai orang tua

        $setoran = SetoranHafalan::with([
            'santri',
            'pengurus',
            'evaluasi'
        ])
            ->whereHas('santri', function ($query) use ($orangTua) {
                $query->where('id_orang_tua', $orangTua->id);
            })
            ->latest()
            ->paginate(10);

        return view('orang-tua.hafalananak.index', compact('setoran'));
    }

    public function show($id)
    {
        $setoran = SetoranHafalan::with([
            'santri',
            'pengurus',
            'evaluasi'
        ])->findOrFail($id);



        return view('orang-tua.hafalananak.show', compact('setoran'));
    }
}
