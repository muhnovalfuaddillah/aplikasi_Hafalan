<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EvaluasiHafalan;
use App\Models\SetoranHafalan;
use Illuminate\Http\Request;

class EvaluasiHafalanController extends Controller
{
    /**
     * Tampilkan daftar evaluasi
     */
    public function index()
    {
        $evaluasi = EvaluasiHafalan::with('setoran.santri')
            ->latest()
            ->paginate(10);

        return view('admin.evaluasi.index', compact('evaluasi'));
    }

    /**
     * Form tambah evaluasi
     */
    public function create($id_setoran)
    {
        $setoran = SetoranHafalan::with('santri')->findOrFail($id_setoran);

        if ($setoran->evaluasi) {
            return redirect()
                ->route('evaluasi.edit', $setoran->evaluasi->id)
                ->with('info', 'Evaluasi sudah ada, silakan edit.');
        }

        return view('admin.evaluasi.create', compact('setoran'));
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
            ->route('setoran.index')
            ->with('success', 'Evaluasi berhasil disimpan.');
    }

    /**
     * Detail evaluasi
     */
    public function show($id)
    {
        $evaluasi = EvaluasiHafalan::with('setoran.santri')->findOrFail($id);

        return view('admin.evaluasi.show', compact('evaluasi'));
    }

    /**
     * Form edit evaluasi
     */
    public function edit($id)
    {
        $evaluasi = EvaluasiHafalan::with('setoran.santri')->findOrFail($id);

        return view('admin.evaluasi.edit', compact('evaluasi'));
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
            ->route('setoran.index')
            ->with('success', 'Evaluasi berhasil diperbarui.');
    }

    /**
     * Hapus evaluasi
     */
    public function destroy($id)
    {
        EvaluasiHafalan::findOrFail($id)->delete();

        return redirect()
            ->route('setoran.index')
            ->with('success', 'Evaluasi berhasil dihapus.');
    }
}