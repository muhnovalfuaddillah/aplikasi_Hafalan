<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EvaluasiHafalan;
use App\Models\SetoranHafalan;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengurus;

class EvaluasiHafalanController extends Controller
{
    public function index()
    {

        // Ambil ID setoran TERBARU per santri
        $latestSetoranIds = SetoranHafalan::selectRaw('MAX(id) as id')
            ->groupBy('id_santri');

        // Ambil data lengkap berdasarkan ID tadi
        $monitoring = SetoranHafalan::with(['santri', 'pengurus', 'evaluasi'])
            ->whereIn('id', $latestSetoranIds)
            ->latest()
            ->paginate(10);

        return view('pengurus.monitoring.index', compact('monitoring'));
    }
    public function create($id_setoran)
    {
        $setoran = SetoranHafalan::with('santri')->findOrFail($id_setoran);

        if ($setoran->evaluasi) {
            return redirect()
                ->route('evaluasi.edit', $setoran->evaluasi->id)
                ->with('info', 'Evaluasi sudah ada, silakan edit.');
        }

        return view('pengurus.evaluasi.create', compact('setoran'));
    }

    /**
     * Simpan evaluasi baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_setoran' => 'required|exists:setoran_hafalan,id',
            'kelancaran' => 'required|string',
            'tajwid'     => 'required|string',
            'ketepatan'  => 'required|string',
            'catatan'    => 'nullable|string',
        ]);

        if (EvaluasiHafalan::where('id_setoran', $validated['id_setoran'])->exists()) {
            return back()->with('error', 'Evaluasi sudah ada.');
        }

        EvaluasiHafalan::create($validated);

        return redirect()
            ->route('pengurus.setoran.index')
            ->with('success', 'Evaluasi berhasil disimpan.');
    }

    /**
     * Detail evaluasi
     */

    /**
     * Form edit evaluasi
     */
    public function edit($id)
    {
        $evaluasi = EvaluasiHafalan::with('setoran.santri')->findOrFail($id);

        return view('pengurus.evaluasi.edit', compact('evaluasi'));
    }

    /**
     * Update evaluasi
     */
    public function update(Request $request, $id)
    {
        $evaluasi = EvaluasiHafalan::findOrFail($id);

        $validated = $request->validate([
            'kelancaran' => 'required|string',
            'tajwid'     => 'required|string',
            'ketepatan'  => 'required|string',
            'catatan'    => 'nullable|string',
        ]);

        $evaluasi->update($validated);

        return redirect()
            ->route('pengurus.setoran.index')
            ->with('success', 'Evaluasi berhasil diperbarui.');
    }

    public function show($id)
    {
        $evaluasi = EvaluasiHafalan::with('setoran.santri')->findOrFail($id);

        return view('pengurus.evaluasi.show', compact('evaluasi'));
    }

    /**
     * Hapus evaluasi
     */
    public function destroy($id)
    {
        EvaluasiHafalan::findOrFail($id)->delete();

        return redirect()
            ->route('pengurus.setoran.index')
            ->with('success', 'Evaluasi berhasil dihapus.');
    }
}
