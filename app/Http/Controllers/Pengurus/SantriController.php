<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Santri;
use Illuminate\Support\Facades\Auth;
use App\Models\EvaluasiHafalan;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // ambil pengurus
        $pengurus = $user->pengurus;

        if (!$pengurus) {
            abort(403, 'User bukan pengurus');
        }

    

        // ambil halaqah berdasarkan pengurus
        $halaqah = \App\Models\Halaqah::where('pengurus_id', $pengurus->id)->first();

        if (!$halaqah) {
            abort(403, 'Pengurus belum punya halaqah');
        }

        // ambil santri berdasarkan halaqah
        $query = Santri::with(['halaqah', 'orangTua'])
            ->where('id_halaqah', $halaqah->id);

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // ambil evaluasi hafalan terakhir 
        $query->with(['setoranHafalan' => function ($q) {
            $q->latest()->first();
        }, 'setoranHafalan.evaluasi']);

        $santri = $query->paginate(10);

        return view('pengurus.santri.index', compact('santri'));
    }

    public function show($id)
    {
        $user = Auth::user();

        // 🔥 pastikan user adalah pengurus
        $pengurus = $user->pengurus;
        if (!$pengurus) {
            abort(403, 'User bukan pengurus');
        }

        // 🔥 ambil halaqah milik pengurus
        $halaqah = $pengurus->halaqah;
        if (!$halaqah) {
            abort(403, 'Pengurus belum punya halaqah');
        }

        // 🔥 ambil santri sesuai halaqah
        $santri = Santri::with(['halaqah', 'orangTua'])
            ->where('id', $id)
            ->where('id_halaqah', $halaqah->id)
            ->firstOrFail();

        return view('pengurus.santri.show', compact('santri'));
    }
}
