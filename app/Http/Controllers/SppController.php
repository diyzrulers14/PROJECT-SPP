<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TarifSpp;

class SppController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        // Mengambil data tarif SPP langsung dari tabel master tarif_spp
        $spp = TarifSpp::when($search, function($query) use ($search) {
                return $query->where('tahun_ajaran', 'like', "%{$search}%")
                             ->orWhere('nama_tarif', 'like', "%{$search}%")
                             ->orWhere('nominal', 'like', "%{$search}%");
            })
            ->paginate(10); 

        // Hitung statistik untuk Card Premium atas
        $tahunAjaran = TarifSpp::max('tahun_ajaran') ?? '2025/2026'; 
        $totalSpp = TarifSpp::count();
        $totalKoleksi = TarifSpp::sum('nominal'); 
        $completionRate = 100; // Standar visual presentasi

        return view('admin.spp.index', compact(
            'spp', 
            'tahunAjaran', 
            'totalSpp', 
            'totalKoleksi', 
            'completionRate'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nominal'      => 'required|numeric',
            'tahun_ajaran' => 'required|string',
        ]);

        try {
            TarifSpp::create([
                'nama_tarif'   => 'SPP Tahun ' . $request->tahun_ajaran, // Mengisi otomatis kolom wajib MySQL
                'nominal'      => $request->nominal,
                'tahun_ajaran' => $request->tahun_ajaran,
                'keterangan'   => 'Tarif SPP Otomatis',
                'is_aktif'     => 1, 
            ]);

            return redirect()->to('/admin/spp')->with('success', 'Tarif SPP Berhasil Ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan tarif: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tarifSpp = TarifSpp::findOrFail($id);

        $request->validate([
            'nominal'      => 'required|numeric',
            'tahun_ajaran' => 'required|string',
        ]);

        try {
            $tarifSpp->update([
                'nama_tarif'   => 'SPP Tahun ' . $request->tahun_ajaran,
                'nominal'      => $request->nominal,
                'tahun_ajaran' => $request->tahun_ajaran,
                'is_aktif'     => $request->has('is_aktif') ? 1 : 0,
            ]);

            return redirect()->to('/admin/spp')->with('success', 'Tarif SPP Berhasil Diperbarui!');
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
            $tarifSpp = TarifSpp::findOrFail($id);
            $tarifSpp->delete();

            return redirect()->back()->with('success', 'Tarif SPP berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus! Data tarif ini sudah digunakan pada transaksi siswa.');
        }
    }
}