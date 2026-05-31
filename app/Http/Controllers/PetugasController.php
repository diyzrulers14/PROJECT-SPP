<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    // 1. MENAMPILKAN DAFTAR PETUGAS DARI TABEL ASLI 'PETUGAS'
    public function index(Request $request)
    {
        // ⚡ FIXED: Query diarahkan ke tabel 'petugas' agar properti 'email' & 'jabatan' terbaca sempurna!
        $petugas = DB::table('petugas')
                    ->select('id_petugas', 'username', 'nama_petugas', 'jabatan', 'email', 'no_hp', 'role')
                    ->get();
        
        // Hitung statistik dashboard atas berdasarkan tabel petugas
        $totalPetugas = DB::table('petugas')->where('role', 'petugas')->count();
        $totalAdmin = DB::table('petugas')->where('role', 'admin')->count();
        $activeToday = DB::table('petugas')
                        ->whereDate('created_at', now()->format('Y-m-d'))
                        ->count();
        
        return view('admin.petugas.index', compact('petugas', 'totalPetugas', 'totalAdmin', 'activeToday'));
    }

    // 2. PROSES TAMBAH PETUGAS BARU
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:petugas,username',
            'password' => 'required|min:4',
            'nama_petugas' => 'required',
        ]);

        // Simpan ke tabel petugas
        DB::table('petugas')->insert([
            'nama_petugas' => $request->nama_petugas,
            'username'     => $request->username,
            'password'     => Hash::make($request->password), 
            'jabatan'      => $request->jabatan ?? 'Petugas',
            'email'        => $request->email,
            'no_hp'        => $request->no_hp,
            'role'         => 'petugas',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()->back()->with('success', 'Data Petugas Berhasil Ditambahkan!');
    }

    // 3. PROSES EDIT PETUGAS
    public function update(Request $request, $id_petugas) 
    {
        $request->validate([
            'nama_petugas' => 'required',
            'username'     => 'required|unique:petugas,username,' . $id_petugas . ',id_petugas', 
        ]);

        $data = [
            'nama_petugas' => $request->nama_petugas,
            'username'     => $request->username,
            'email'        => $request->email,
            'jabatan'      => $request->jabatan ?? 'Petugas',
            'no_hp'        => $request->no_hp,
            'updated_at'   => now(),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('petugas')->where('id_petugas', $id_petugas)->update($data);

        return redirect()->back()->with('success', 'Data Petugas Berhasil Diupdate!');
    }

    // 4. PROSES HAPUS PETUGAS
    public function destroy($id_petugas)
    {
        DB::table('petugas')->where('id_petugas', $id_petugas)->delete();

        return redirect()->back()->with('success', 'Data Petugas Berhasil Dihapus!');
    }
}