<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Halaqah;
use App\Models\Pengurus;

class HalaqahController extends Controller
{
    /**
     * Menampilkan daftar halaqah
     */
    public function index()
    {
        $halaqah = Halaqah::with('pengurus')->get();
        return view('admin.halaqah.index', compact('halaqah'));
    }

    /**
     * Form tambah halaqah
     */
    public function create()
    {
        $pengurus = Pengurus::whereDoesntHave('halaqah')->get();
        return view('admin.halaqah.create', compact('pengurus'));
    }

    /**
     * Simpan data halaqah
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_halaqah' => 'required|string|max:255',
            'pengurus_id'  => 'nullable|exists:pengurus,id'
        ]);

        Halaqah::create([
            'nama_halaqah' => $request->nama_halaqah,
            'pengurus_id'  => $request->pengurus_id
        ]);

        return redirect()->route('halaqah.index')
            ->with('success', 'Halaqah berhasil ditambahkan');
    }

    /**
     * Form edit halaqah
     */
    public function edit($id)
    {
        $halaqah = Halaqah::findOrFail($id);
        $pengurus = Pengurus::all();

        return view('admin.halaqah.edit', compact('halaqah', 'pengurus'));
    }

    /**
     * Update data halaqah
     */
    public function update(Request $request, $id)
    {
        $halaqah = Halaqah::findOrFail($id);

        $request->validate([
            'nama_halaqah' => 'required|string|max:255',
            'pengurus_id'  => 'nullable|exists:pengurus,id'
        ]);

        $halaqah->update([
            'nama_halaqah' => $request->nama_halaqah,
            'pengurus_id'  => $request->pengurus_id
        ]);

        return redirect()->route('halaqah.index')
            ->with('success', 'Halaqah berhasil diperbarui');
    }

    public function show($id)
{
    $halaqah = Halaqah::with(['pengurus', 'santri'])->findOrFail($id);
    return view('admin.halaqah.show', compact('halaqah'));
}

    /**
     * Hapus halaqah
     */
    public function destroy($id)
    {
        $halaqah = Halaqah::findOrFail($id);

        // pengurus_id akan otomatis jadi null (onDelete set null)
        $halaqah->delete();

        return redirect()->route('halaqah.index')
            ->with('success', 'Halaqah berhasil dihapus');
    }
}