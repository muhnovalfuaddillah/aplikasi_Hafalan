<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    /**
     * Menampilkan daftar periode
     */
    public function index()
    {
        $periode = Periode::withCount('laporanHafalan')->get();
        return view('admin.periode.index', compact('periode'));
    }

    /**
     * Form tambah periode
     */
    public function create()
    {
        return view('admin.periode.create');
    }

    /**
     * Simpan data periode
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_periode'  => 'required|string|max:100',
            'tahun_ajaran'  => 'required|string|max:20',
        ]);

        Periode::create([
            'nama_periode' => $request->nama_periode,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()->route('periode.index')
            ->with('success', 'Periode berhasil ditambahkan');
    }

    /**
     * Detail periode + laporan hafalan
     */
    public function show($id)
    {
        $periode = Periode::with('laporanHafalan')->findOrFail($id);
        return view('admin.periode.show', compact('periode'));
    }

    /**
     * Form edit periode
     */
    public function edit($id)
    {
        $periode = Periode::findOrFail($id);
        return view('admin.periode.edit', compact('periode'));
    }

    /**
     * Update data periode
     */
    public function update(Request $request, $id)
    {
        $periode = Periode::findOrFail($id);

        $request->validate([
            'nama_periode' => 'required|string|max:100',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        $periode->update([
            'nama_periode' => $request->nama_periode,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()->route('admin.periode.index')
            ->with('success', 'Periode berhasil diperbarui');
    }

    /**
     * Hapus periode
     */
    public function destroy($id)
    {
        $periode = Periode::findOrFail($id);

        // Jika ada laporan hafalan, sebaiknya dicegah (opsional)
        if ($periode->laporanHafalan()->count() > 0) {
            return redirect()->route('periode.index')
                ->with('error', 'Periode tidak dapat dihapus karena sudah memiliki laporan hafalan');
        }

        $periode->delete();

        return redirect()->route('periode.index')
            ->with('success', 'Periode berhasil dihapus');
    }
}