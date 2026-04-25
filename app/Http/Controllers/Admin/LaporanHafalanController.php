<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanHafalan;
use App\Models\Santri;
use App\Models\Periode;
use Illuminate\Http\Request;

class LaporanHafalanController extends Controller
{
    /**
     * Tampilkan daftar laporan hafalan
     */
    public function index()
    {
        $laporan = LaporanHafalan::with(['santri', 'periode'])
            ->latest()
            ->get();

        return view('admin.laporan_hafalan.index', compact('laporan'));
    }

    /**
     * Form tambah laporan hafalan
     */
    public function create()
    {
        $santri  = Santri::orderBy('nama')->get();
        $periode = Periode::orderBy('tahun_ajaran')->get();

        return view('admin.laporan_hafalan.create', compact('santri', 'periode'));
    }

    /**
     * Simpan laporan hafalan
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_santri'  => 'required|exists:santri,id',
            'id_periode' => 'required|exists:periode,id',
            'total_juz'  => 'required|numeric|min:0|max:30',
            'keterangan' => 'nullable|string',
        ]);

        LaporanHafalan::create($request->all());

        return redirect()->route('laporan-hafalan.index')
            ->with('success', 'Laporan hafalan berhasil ditambahkan');
    }

    /**
     * Detail laporan hafalan
     */
    public function show($id)
    {
        $laporan = LaporanHafalan::with(['santri', 'periode'])
            ->findOrFail($id);

        return view('admin.laporan_hafalan.show', compact('laporan'));
    }

    /**
     * Form edit laporan hafalan
     */
    public function edit($id)
    {
        $laporan = LaporanHafalan::findOrFail($id);
        $santri  = Santri::orderBy('nama')->get();
        $periode = Periode::orderBy('tahun_ajaran')->get();

        return view('admin.laporan_hafalan.edit', compact(
            'laporan',
            'santri',
            'periode'
        ));
    }

    /**
     * Update laporan hafalan
     */
    public function update(Request $request, $id)
    {
        $laporan = LaporanHafalan::findOrFail($id);

        $request->validate([
            'id_santri'  => 'required|exists:santri,id',
            'id_periode' => 'required|exists:periode,id',
            'total_juz'  => 'required|numeric|min:0|max:30',
            'keterangan' => 'nullable|string',
        ]);

        $laporan->update($request->all());

        return redirect()->route('laporan-hafalan.index')
            ->with('success', 'Laporan hafalan berhasil diperbarui');
    }

    /**
     * Hapus laporan hafalan
     */
    public function destroy($id)
    {
        LaporanHafalan::findOrFail($id)->delete();

        return redirect()->route('laporan-hafalan.index')
            ->with('success', 'Laporan hafalan berhasil dihapus');
    }
}