<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pengurus;
use App\Models\OrangTua;
use App\Models\Halaqah;
use App\Models\Santri;
use App\Models\Periode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@tahfidz.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Buat Pengurus & Profilnya
        $userPengurus = User::create([
            'name' => 'Ustadz Ahmad',
            'email' => 'ahmad@tahfidz.com',
            'password' => Hash::make('password'),
            'role' => 'pengurus',
        ]);

        $pengurus = Pengurus::create([
            'user_id' => $userPengurus->id,
            'nama' => 'Ahmad Fauzi, S.Pd.I',
            'no_hp' => '081234567890',
        ]);

        // 3. Buat Orang Tua & Profilnya
        $userOrtu = User::create([
            'name' => 'Bapak Budi',
            'email' => 'budi@tahfidz.com',
            'password' => Hash::make('password'),
            'role' => 'orang_tua',
        ]);

        $orangTua = OrangTua::create([
            'user_id' => $userOrtu->id,
            'nama' => 'Budi Santoso',
            'no_hp' => '08987654321',
            'alamat' => 'Jl. Pesantren No. 123',
        ]);

        // 4. Buat Halaqah
        $halaqah = Halaqah::create([
            'nama_halaqah' => 'Mutqin',
            'pengurus_id' => $pengurus->id,
        ]);
        $halaqah = Halaqah::create([
            'nama_halaqah' => 'Ziadah',
            'pengurus_id' => $pengurus->id,
        ]);
        $halaqah = Halaqah::create([
            'nama_halaqah' => 'Mengaji',
            'pengurus_id' => $pengurus->id,
        ]);


        // 5. Buat Santri
        Santri::create([
            'nis' => '2024001',
            'nama' => 'Zaid bin Tsabit',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2012-05-10',
            'id_halaqah' => $halaqah->id,
            'id_orang_tua' => $orangTua->id,
        ]);

        // 6. Buat Periode
        Periode::create([
            'nama_periode' => 'Semester Ganjil',
            'tahun_ajaran' => '2024/2025',
        ]);
    }
}