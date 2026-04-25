<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Pengurus;
use App\Models\Halaqah;
use App\Models\User;
use App\Models\OrangTua;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Menampilkan Dashboard Utama Admin.
     */
    public function index()
    {
        $statistik = [
            'total_santri'   => Santri::count(),
            'total_pengurus' => Pengurus::count(),
            'total_halaqah'  => Halaqah::count(),
            'total_user'     => User::count(),
        ];

        // Aktivitas terbaru dari setoran hafalan
        $aktivitas_terbaru = \App\Models\SetoranHafalan::with(['santri', 'pengurus'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('statistik', 'aktivitas_terbaru'));
    }

    /**
     * Manajemen Data Santri.
     */
    public function dataSantri()
    {
        // Mengambil santri beserta relasi orang tua dan halaqah
        $data_santri = Santri::with(['orangTua', 'halaqah'])->latest()->paginate(10);
        return view('admin.santri.index', compact('data_santri'));
    }

    /**
     * Manajemen Data Pengurus.
     */
    public function dataPengurus()
    {
        // Mengambil pengurus beserta akun user-nya
        $data_pengurus = Pengurus::with('user')->latest()->paginate(10);
        return view('admin.pengurus.index', compact('data_pengurus'));
    }

    /**
     * Manajemen Data Halaqah.
     */
    public function dataHalaqah()
    {
        $data_halaqah = Halaqah::with('pembimbing')->latest()->paginate(10);
        return view('admin.halaqah.index', compact('data_halaqah'));
    }
}