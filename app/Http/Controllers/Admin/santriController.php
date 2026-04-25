<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\Halaqah;
use App\Models\OrangTua;
use Illuminate\Http\Request;

class SantriController extends Controller
{
    /**
     * Menampilkan daftar santri dengan paginasi.
     */
    public function index()
    {
        $data_santri = Santri::with(['orangTua', 'halaqah'])->latest()->paginate(10);
        return view('admin.santri.index', compact('data_santri'));
    }

    /**
     * Menampilkan form tambah santri.
     * Hanya menampilkan orang tua yang belum terikat dengan santri manapun.
     */
    public function create()
    {
        $data_halaqah = Halaqah::all();
        $data_orang_tua = OrangTua::all();

        return view('admin.santri.create', compact('data_halaqah', 'data_orang_tua'));
    }

    /**
     * Menyimpan data santri baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:santri,nis',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'id_halaqah' => 'nullable|exists:halaqah,id',
            'id_orang_tua' => 'required|exists:orang_tua,id',
        ]);

        Santri::create($validated);

        return redirect()->route('santri.index')
            ->with('success', 'Data santri berhasil ditambahkan.');
    }

    /**
     * Menampilkan profil detail santri.
     */
    public function show($id)
    {
        $santri = Santri::with(['orangTua', 'halaqah', 'setoranHafalan'])->findOrFail($id);
        return view('admin.santri.show', compact('santri'));
    }

    /**
     * Menampilkan form edit santri.
     * Menampilkan orang tua yang belum punya anak, PLUS orang tua asli santri tersebut.
     */
    public function edit($id)
    {
        $santri = Santri::findOrFail($id);
        $data_halaqah = Halaqah::all();

        // Filter: Ambil orang tua yang belum punya anak ATAU orang tua yang memang milik santri ini
        $data_orang_tua = OrangTua::whereDoesntHave('anak')
            ->orWhere('id', $santri->id_orang_tua)
            ->get();

        return view('admin.santri.edit', compact('santri', 'data_halaqah', 'data_orang_tua'));
    }

    /**
     * Memperbarui data santri di database.
     */
    public function update(Request $request, $id)
    {
        $santri = Santri::findOrFail($id);

        $validated = $request->validate([
            'nis' => 'required|unique:santri,nis,' . $id,
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'id_halaqah' => 'nullable|exists:halaqah,id',
            'id_orang_tua' => 'required|exists:orang_tua,id',
        ]);

        $santri->update($validated);

        return redirect()->route('santri.index')
            ->with('success', 'Data santri berhasil diperbarui.');
    }

    /**
     * Menghapus data santri.
     */
    public function destroy($id)
    {
        try {
            $santri = Santri::findOrFail($id);
            $santri->delete();

            return redirect()->route('santri.index')->with('success', 'Data santri telah berhasil dihapus secara permanen.');
        } catch (\Exception $e) {
            return redirect()->route('santri.index')->with('error', 'Gagal menghapus data. Pastikan tidak ada data terkait lainnya.');
        }
    }
}
