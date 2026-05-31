<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Ambil keyword dari input search di form Blade
        $search = $request->get('search');

        // 2. Query data kelas + Hitung jumlah siswa di tiap kelas secara otomatis (withCount)
        $kelas = Kelas::withCount('siswa')
            ->when($search, function($query) use ($search) {
                return $query->where('nama_kelas', 'like', "%{$search}%")
                             ->orWhere('jurusan', 'like', "%{$search}%")
                             ->orWhere('wali_kelas', 'like', "%{$search}%");
            })
            ->paginate(10); // Tetap pakai paginate biar ga error firstItem()

        $totalKelas = Kelas::count();

        // 3. Lempar ke view admin.kelas.index
        return view('admin.kelas.index', compact('kelas', 'totalKelas'));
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
        // 1. Validasi Input (Disamakan dengan field form modal tambah)
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas',
            'tingkat'    => 'required',
            'jurusan'    => 'required',
            'wali_kelas' => 'nullable', // Boleh kosong kalau belum ada gurunya
        ]);

        // 2. Simpan ke database
        try {
            Kelas::create([
                'nama_kelas' => $request->nama_kelas,
                'tingkat'    => $request->tingkat,
                'jurusan'    => $request->jurusan,
                'wali_kelas' => $request->wali_kelas,
            ]);

            return redirect()->to('/admin/kelas')->with('success', 'Data Kelas Berhasil Disimpan!');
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
    public function update(Request $request, string $id)
    {
        // 1. Cari data kelas berdasarkan ID
        $kelas = Kelas::findOrFail($id);

        // 2. Validasi inputan edit
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas,' . $id,
            'tingkat'    => 'required',
            'jurusan'    => 'required',
            'wali_kelas' => 'nullable',
        ]);

        // 3. Proses update
        try {
            $kelas->update([
                'nama_kelas' => $request->nama_kelas,
                'tingkat'    => $request->tingkat,
                'jurusan'    => $request->jurusan,
                'wali_kelas' => $request->wali_kelas,
            ]);

            return redirect()->to('/admin/kelas')->with('success', 'Data Kelas Berhasil Diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $kelas = Kelas::findOrFail($id);
            $kelas->delete();

            return redirect()->back()->with('success', 'Data kelas berhasil dihapus!');
        } catch (\Exception $e) {
            // Jaga-jaga kalau kelas gagal dihapus karena masih terikat dengan data siswa (Foreign Key Constraint)
            return redirect()->back()->with('error', 'Gagal menghapus! Data kelas masih digunakan oleh siswa.');
        }
    }
}