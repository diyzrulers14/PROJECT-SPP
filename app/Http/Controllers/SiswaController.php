<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // Balikin pakai paginate biar link pagination di bawah tabel gak error
    $siswa = Siswa::paginate(10); 
    
    $totalSiswa = Siswa::count();
    $activeCount = Siswa::where('status', 'active')->count();
    $pendingCount = Siswa::where('status', 'pending')->count();
    $kelas = Kelas::all();

    return view('admin.siswa.index', compact('siswa', 'totalSiswa', 'activeCount', 'pendingCount', 'kelas'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (Sudah disamakan dengan field database & input HTML)
        $request->validate([
            'nis'           => 'required|unique:siswa,nis',
            'nisn'          => 'required',
            'nama'          => 'required',
            'kelas_id'      => 'required', // FIX: diubah dari id_kelas ke kelas_id
            'jenis_kelamin' => 'required',
            'no_hp'         => 'required',
            'alamat'        => 'required',
            'password'      => 'required',
        ]);

        // 2. Simpan ke Database
        try {
            Siswa::create([
                'nis'           => $request->nis,
                'nisn'          => $request->nisn,
                'nama'          => $request->nama,
                'kelas_id'      => $request->kelas_id, // FIX: disesuaikan dengan input form HTML
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat'        => $request->alamat,
                'no_hp'         => $request->no_hp,
                'password'      => bcrypt($request->password), // Menggunakan password yang diinput user
                'status'        => 'active',
            ]);

            return redirect()->to('/admin/siswa')->with('success', 'Data Siswa Berhasil Disimpan!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal simpan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $nis)
    {
        // Ambil data siswa berdasarkan NIS
        $siswa = Siswa::where('nis', $nis)->firstOrFail();

        $request->validate([
            'nama'          => 'required',
            'kelas_id'      => 'required',
            'jenis_kelamin' => 'required',
            'no_hp'         => 'required',
            'alamat'        => 'required',
        ]);

        try {
            $siswa->update([
                'nama'          => $request->nama,
                'kelas_id'      => $request->kelas_id,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat'        => $request->alamat,
                'no_hp'         => $request->no_hp,
            ]);

            return redirect()->to('/admin/siswa')->with('success', 'Data Siswa Berhasil Diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $nis)
    {
        try {
            // FIX: Parameter diubah dari $id menjadi $nis agar tidak nyari kolom id bawaan Laravel
            $siswa = Siswa::where('nis', $nis)->firstOrFail();
            $siswa->delete();

            return redirect()->back()->with('success', 'Data siswa berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}