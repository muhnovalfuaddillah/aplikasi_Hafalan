<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SetoranHafalan;
use App\Models\Santri;
use App\Models\Pengurus;
use Illuminate\Http\Request;

class SetoranHafalanController extends Controller
{
    /**
     * Daftar setoran hafalan
     */
    public function index()
    {
        $setoran = SetoranHafalan::with([
            'santri',
            'pengurus',
            'evaluasi'
        ])->latest()->paginate(10);

        return view('admin.setoran.index', compact('setoran'));
    }

    /**
     * Form tambah setoran
     */
    public function create()
    {
        $santri = Santri::all();
        $pengurus = Pengurus::all();

        return view('admin.setoran.create', compact('santri', 'pengurus'));
    }

    /**
     * Simpan setoran
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_santri'       => 'required|exists:santri,id',
            'id_pengurus'     => 'required|exists:pengurus,id',
            'juz'             => 'required|integer|min:1|max:30',
            'surat'           => 'required|string|max:100',
            'ayat_mulai'      => 'required|integer|min:1',
            'ayat_selesai'    => 'required|integer|min:1|gte:ayat_mulai',
            'tanggal_setoran' => 'required|date',
        ]);

        SetoranHafalan::create($validated);

        return redirect()
            ->route('setoran.index')
            ->with('success', 'Setoran hafalan berhasil disimpan.');
    }

    /**
     * Detail setoran
     */
    public function show($id)
    {
        $setoran = SetoranHafalan::with([
            'santri',
            'pengurus',
            'evaluasi'
        ])->findOrFail($id);

        return view('admin.setoran.show', compact('setoran'));
    }

    /**
     * Form edit setoran
     */
    public function edit($id)
    {
        $setoran = SetoranHafalan::findOrFail($id);
        $santri = Santri::all();
        $pengurus = Pengurus::all();

        return view('admin.setoran.edit', compact('setoran', 'santri', 'pengurus'));
    }

    /**
     * Update setoran
     */
    public function update(Request $request, $id)
    {
        $setoran = SetoranHafalan::findOrFail($id);

        $validated = $request->validate([
            'id_santri'       => 'required|exists:santri,id',
            'id_pengurus'     => 'required|exists:pengurus,id',
            'juz'             => 'required|integer|min:1|max:30',
            'surat'           => 'required|string|max:100',
            'ayat_mulai'      => 'required|integer|min:1',
            'ayat_selesai'    => 'required|integer|min:1|gte:ayat_mulai',
            'tanggal_setoran' => 'required|date',
        ]);

        $setoran->update($validated);

        return redirect()
            ->route('setoran.index')
            ->with('success', 'Setoran hafalan berhasil diperbarui.');
    }

    /**
     * Hapus setoran
     */
    public function destroy($id)
    {
        $setoran = SetoranHafalan::findOrFail($id);
        $setoran->delete();

        return redirect()
            ->route('setoran.index')
            ->with('success', 'Setoran hafalan berhasil dihapus.');
    }
}