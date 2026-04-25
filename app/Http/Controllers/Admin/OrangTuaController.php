<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrangTua;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OrangTuaController extends Controller
{
    /**
     * Daftar orang tua (ADMIN)
     */
    public function index()
    {
        $orangTua = OrangTua::with('user')
            ->withCount('anak')
            ->get();

        return view('admin.orang_tua.index', compact('orangTua'));
    }

    /**
     * Form tambah orang tua
     */
    public function create()
    {
        return view('admin.orang_tua.create');
    }

    /**
     * Simpan data orang tua + akun user
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'no_hp'    => 'required',
            'alamat'   => 'required',
        ]);

        // Buat akun user
        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'orang_tua',
        ]);

        // Buat data orang tua
        OrangTua::create([
            'user_id' => $user->id,
            'nama'    => $request->nama,
            'no_hp'   => $request->no_hp,
            'alamat'  => $request->alamat,
        ]);

        return redirect()->route('admin.orang-tua.index')
            ->with('success', 'Orang tua berhasil ditambahkan');
    }

    /**
     * Detail orang tua + data santri
     */
    public function show($id)
    {
        $orangTua = OrangTua::with(['user', 'anak'])->findOrFail($id);
        return view('admin.orang_tua.show', compact('orangTua'));
    }

    /**
     * Form edit orang tua
     */
    public function edit($id)
    {
        $orangTua = OrangTua::with('user')->findOrFail($id);
        return view('admin.orang_tua.edit', compact('orangTua'));
    }

    /**
     * Update data orang tua
     */
    public function update(Request $request, $id)
    {
        $orangTua = OrangTua::findOrFail($id);

        $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $orangTua->user_id,
            'no_hp'  => 'required',
            'alamat' => 'required',
        ]);

        // Update user
        $orangTua->user->update([
            'name'  => $request->nama,
            'email' => $request->email,
        ]);

        // Update orang tua
        $orangTua->update([
            'nama'   => $request->nama,
            'no_hp'  => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.orang-tua.index')
            ->with('success', 'Data orang tua berhasil diperbarui');
    }

    /**
     * Hapus orang tua (ADMIN)
     */
    public function destroy($id)
    {
        $orangTua = OrangTua::findOrFail($id);

        // Hapus user → cascade ke orang_tua & santri
        $orangTua->user->delete();

        return redirect()->route('admin.orang-tua.index')
            ->with('success', 'Data orang tua berhasil dihapus');
    }
}