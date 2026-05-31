<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\TarifSpp;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PembayaranController extends Controller
{
    /**
     * Menampilkan halaman entry transaksi
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return view('admin.transaksi.index');
        } 
        
        // Pakai 'petugas_id' sesuai struktur tabel di phpMyAdmin
        $recentTransaksi = DB::table('pembayaran_spp')
            ->join('siswa', 'pembayaran_spp.nisn', '=', 'siswa.nisn')
            ->where('pembayaran_spp.petugas_id', $user->id)
            ->whereDate('pembayaran_spp.tgl_bayar', now()->toDateString())
            ->orderBy('pembayaran_spp.created_at', 'desc')
            ->select('pembayaran_spp.*', 'siswa.nama as nama_siswa')
            ->take(6)
            ->get();

        return view('petugas.transaksi', compact('recentTransaksi'));
    }

    /**
     * Menampilkan history pembayaran
     */
    public function history(Request $request)
{
    $tab = $request->get('tab', 'semua');
    $search = $request->get('search');
    $kelas_id = $request->get('kelas_id');

    // 1. Query Utama dengan Join yang sudah diperbaiki
    $query = \Illuminate\Support\Facades\DB::table('pembayaran_spp')
        ->join('siswa', 'pembayaran_spp.nisn', '=', 'siswa.nisn')
        ->join('users', 'pembayaran_spp.petugas_id', '=', 'users.id_petugas') 
        ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id');

    // Filter petugas
    if (Auth::user()->role !== 'admin') {
        $query->where('pembayaran_spp.petugas_id', Auth::id());
    }

    // Filter tab, search, kelas
    if ($tab === 'hari_ini') {
        $query->whereDate('pembayaran_spp.tgl_bayar', now()->toDateString());
    } elseif ($tab === 'bulan_ini') {
        $query->whereMonth('pembayaran_spp.tgl_bayar', now()->month)
              ->whereYear('pembayaran_spp.tgl_bayar', now()->year);
    }

    if (!empty($search)) {
        $query->where(function($q) use ($search) {
            $q->where('siswa.nama', 'LIKE', "%$search%")
              ->orWhere('pembayaran_spp.nisn', 'LIKE', "%$search%");
        });
    }

    if (!empty($kelas_id)) {
        $query->where('siswa.kelas_id', $kelas_id);
    }

    $history = $query->select(
            'pembayaran_spp.id_pembayaran', 
            'pembayaran_spp.*',
            'pembayaran_spp.tgl_bayar as tanggal_bayar',
            'pembayaran_spp.bulan_dibayar as nama_bulan',
            'pembayaran_spp.bulan_dibayar as bulan', // ⚡ TAMBAHKAN INI
            'pembayaran_spp.tahun_dibayar as tahun',
            'pembayaran_spp.jumlah_bayar as total_bayar',
            'siswa.nama as nama_siswa',
            'users.nama_petugas as nama_petugas',
            'kelas.nama_kelas',
            \Illuminate\Support\Facades\DB::raw('"Lunas" as status')
        )
        ->orderBy('pembayaran_spp.created_at', 'desc')
        ->paginate(10);

    // 2. Definisi Variabel Statistik (Penting agar tidak Undefined!)
    $totalBulanIni = \Illuminate\Support\Facades\DB::table('pembayaran_spp')
        ->whereMonth('tgl_bayar', now()->month)
        ->whereYear('tgl_bayar', now()->year)
        ->sum('jumlah_bayar');

    $totalSiswa = \Illuminate\Support\Facades\DB::table('siswa')->count() ?: 1;
    $sudahBayarBulanIni = \Illuminate\Support\Facades\DB::table('pembayaran_spp')
        ->whereMonth('tgl_bayar', now()->month)
        ->whereYear('tgl_bayar', now()->year)
        ->distinct('nisn')
        ->count();

    $pending = 0;
    $pctChange = 12.5;
    $kelas = \Illuminate\Support\Facades\DB::table('kelas')->get();
    
    $totalHariIni = \Illuminate\Support\Facades\DB::table('pembayaran_spp')
        ->where('petugas_id', Auth::id())
        ->whereDate('tgl_bayar', now()->toDateString())
        ->sum('jumlah_bayar');

    // 3. Lempar data ke view
    $view = (Auth::user()->role === 'admin') ? 'admin.history.index' : 'petugas.history';
    
    return view($view, compact(
        'history', 
        'totalBulanIni', 
        'totalSiswa', 
        'sudahBayarBulanIni', 
        'pending', 
        'pctChange', 
        'kelas', 
        'totalHariIni'
    ));
}


    // ======================================================================
    // ⚡ 1. TAMBAHKAN: API PREVIEW LAPORAN (Penyelamat 'Tidak ada data')
    // ======================================================================
    public function preview(Request $request)
    {
        $query = \Illuminate\Support\Facades\DB::table('pembayaran_spp')
            ->join('siswa', 'pembayaran_spp.nisn', '=', 'siswa.nisn')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id');

        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $query->whereBetween('pembayaran_spp.tgl_bayar', [$request->tgl_mulai, $request->tgl_selesai]);
        }

        $laporan = $query->select(
            'pembayaran_spp.tgl_bayar as tanggal',
            'pembayaran_spp.nisn',
            'siswa.nama as nama_siswa',
            'kelas.nama_kelas',
            'pembayaran_spp.bulan_dibayar',
            'pembayaran_spp.tahun_dibayar',
            'pembayaran_spp.jumlah_bayar'
        )->orderBy('pembayaran_spp.tgl_bayar', 'asc')->get();

        return response()->json($laporan);
    }

    // ======================================================================
    // ⚡ 2. TAMBAHKAN: FUNGSI UTAMA EXPORT PDF (Penyelamat Undefined Method)
    // ======================================================================
    public function exportPdf(Request $request)
    {
        $query = \Illuminate\Support\Facades\DB::table('pembayaran_spp')
            ->join('siswa', 'pembayaran_spp.nisn', '=', 'siswa.nisn')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id');

        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $query->whereBetween('pembayaran_spp.tgl_bayar', [$request->tgl_mulai, $request->tgl_selesai]);
        }

        $laporan = $query->select(
            'pembayaran_spp.*',
            'siswa.nama as nama_siswa',
            'kelas.nama_kelas'
        )->orderBy('pembayaran_spp.tgl_bayar', 'asc')->get();

        // Menggunakan library DOMPDF premium gess
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.history.pdf', compact('laporan'));
        
        return $pdf->download('Laporan_Rekap_Pembayaran_SPP_' . now()->format('d-m-Y') . '.pdf');
    }
}