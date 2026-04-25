<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengurus;
use App\Models\User;
use App\Models\Halaqah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PengurusController extends Controller
{
    /**
     * Menampilkan daftar pengurus
     */
    public function index()
    {
        $pengurus = Pengurus::with('user')->get();
        return view('admin.pengurus.index', compact('pengurus'));
    }

    /**
     * Form tambah pengurus
     */
    public function create()
    {
        return view('admin.pengurus.create');
    }

    /**
     * Simpan data pengurus
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'no_hp'    => 'required'
        ]);

        // 1. Buat user
        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pengurus'
        ]);

        // 2. Buat pengurus
        Pengurus::create([
            'user_id' => $user->id,
            'nama'    => $request->nama,
            'no_hp'   => $request->no_hp
        ]);

        return redirect()->route('pengurus.index')
            ->with('success', 'Pengurus berhasil ditambahkan');
    }

    /**
     * Form edit pengurus
     */
    public function edit($id)
    {
        $pengurus = Pengurus::with('user')->findOrFail($id);
        return view('admin.pengurus.edit', compact('pengurus'));
    }

    /**
     * Update data pengurus
     */
   public function update(Request $request, $id)
{
    $pengurus = Pengurus::with('user')->findOrFail($id);

    $request->validate([
        'nama'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email,' . $pengurus->user_id,
        'no_hp'    => 'required',
        'password' => 'nullable|min:6|confirmed'
    ]);

    // ===== UPDATE USER =====
    $userData = [
        'name'  => $request->nama,
        'email' => $request->email,
    ];

    // Jika password diisi
    if ($request->filled('password')) {
        $userData['password'] = Hash::make($request->password);
    }

    $pengurus->user->update($userData);

    // ===== UPDATE PENGURUS =====
    $pengurus->update([
        'nama'  => $request->nama,
        'no_hp' => $request->no_hp
    ]);

    return redirect()->route('pengurus.index')
        ->with('success', 'Pengurus berhasil diperbarui');
}

    /**
     * Hapus pengurus
     */
    public function destroy($id)
    {
        $pengurus = Pengurus::findOrFail($id);

        // hapus user → otomatis hapus pengurus (cascade)
        $pengurus->user->delete();

        return redirect()->route('pengurus.index')
            ->with('success', 'Pengurus berhasil dihapus');
    }
}