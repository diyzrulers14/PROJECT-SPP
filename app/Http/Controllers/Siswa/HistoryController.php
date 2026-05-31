<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PembayaranSpp;

class HistoryController extends Controller
{
    public function index()
    {
        // A. Ambil data siswa yang sedang login lewat guard siswa
        $siswa   = auth('siswa')->user();
        $tahun   = now()->year;

        // B. Ambil history pembayaran berdasarkan NISN siswa gess
        $history = PembayaranSpp::where('nisn', $siswa->nisn)
            ->with(['petugas'])
            ->latest()
            ->paginate(10);

        $bulanNames = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        // Ganti bagian ini di HistoryController.php
        $sudahBayar = PembayaranSpp::where('nisn', $siswa->nisn)
        ->where('tahun_dibayar', $tahun)
        ->get()
        ->map(function($item) {
            // Memastikan data yang diambil konsisten (entah itu angka atau string bulan)
            return is_numeric($item->bulan_dibayar) ? (int)$item->bulan_dibayar : $item->bulan_dibayar;
        })
        ->toArray();

        $bulanTunggakan = [];
        for ($m = 1; $m <= now()->month; $m++) {
            // Cek jika bulan dalam bentuk angka ATAU nama bulan tidak ada di list pembayaran
            if (!in_array($m, $sudahBayar) && !in_array($bulanNames[$m], $sudahBayar)) {
                $bulanTunggakan[] = $bulanNames[$m];
            }
        }

        return view('siswa.history', compact('history', 'siswa', 'bulanTunggakan'));
    }

    public function kwitansiPdf(PembayaranSpp $pembayaran)
    {
        $siswa = auth('siswa')->user();
        
        // FIX 3: Validasi keamanan cetak PDF dicocokkan berdasarkan 'nisn' gess
        if ($pembayaran->nisn !== $siswa->nisn) {
            abort(403);
        }

        $pembayaran->load(['siswa.kelas', 'petugas']);
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.kwitansi', compact('pembayaran'));
        $pdf->setPaper([0, 0, 595, 420]);
        
        return $pdf->download("kwitansi-{$pembayaran->no_transaksi}.pdf");
    }
}