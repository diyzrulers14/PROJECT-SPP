<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\PembayaranSpp;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data siswa yang sedang login
        $siswa = auth('siswa')->user();
        $tahun = now()->year;
        
        // List nama bulan sesuai dengan format string di database phpMyAdmin lu gess
        $bulanNames = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        // 2. Loop status bulan (menyesuaikan format string di database phpMyAdmin lu)
        $statusBulan = [];
        for ($m = 1; $m <= 12; $m++) {
            $namaBulanIndo = $bulanNames[$m];
            
            // FIX: Menggunakan 'pembayaran_spp' dan kolom relasi 'nisn'
            $bayar = DB::table('pembayaran_spp')
                ->where('nisn', $siswa->nisn)
                ->where('bulan_dibayar', $namaBulanIndo)
                ->where('tahun_dibayar', $tahun)
                ->first();

            $statusBulan[] = [
                'bulan'      => $m,
                'nama'       => $namaBulanIndo,
                'status'     => $bayar ? 'lunas' : 'belum',
                'pembayaran' => $bayar,
            ];
        }

        // 3. Kalkulasi data statistik untuk disuplai ke Stat Cards blade lu
        $lunasCount = collect($statusBulan)->where('status', 'lunas')->count();
        
        // Mengambil nominal SPP default bawaan model siswa lu dikali 12 bulan
        $nominalBulanan = $siswa->nominal_spp ?? 150000;
        $totalTagihan = 12 * $nominalBulanan;
        
        // FIX: Sum kolom 'jumlah_bayar' dan filter berdasarkan 'nisn' & 'tahun_dibayar'
        $totalBayar = DB::table('pembayaran_spp')
            ->where('nisn', $siswa->nisn)
            ->where('tahun_dibayar', $tahun)
            ->sum('jumlah_bayar') ?? 0;

        // 4. Cek Status Bulan Berjalan Ini
        $bulanIniIndo = $bulanNames[now()->month];
        $statusBulanIni = DB::table('pembayaran_spp')
            ->where('nisn', $siswa->nisn)
            ->where('bulan_dibayar', $bulanIniIndo)
            ->where('tahun_dibayar', $tahun)
            ->exists() ? 'lunas' : 'belum';

        // 5. Ambil 3 Transaksi Terakhir dengan Mapping properti agar klop dengan $h di blade lu Syha
        $recentHistory = DB::table('pembayaran_spp')
            ->where('nisn', $siswa->nisn)
            ->orderBy('tgl_bayar', 'desc')
            ->take(3)
            ->get()
            ->map(function($t) {
                return (object)[
                    'tanggal_bayar' => $t->tgl_bayar,
                    'no_transaksi'  => 'TRX-00' . $t->id_pembayaran,
                    'nama_bulan'    => $t->bulan_dibayar,
                    'tahun'         => $t->tahun_dibayar,
                    'total_bayar'   => $t->jumlah_bayar,
                    'status'        => 'lunas'
                ];
    });

        // 6. Ambil hitungan notifikasi (Jika model Notifikasi belum siap, di-default ke 0 agar gak eror)
        $unreadNotif = 0;
        try {
            if (class_exists('App\Models\Notifikasi')) {
                $unreadNotif = Notifikasi::unreadCount('siswa', $siswa->id) ?? 0;
            }
        } catch (\Exception $e) {
            $unreadNotif = 0;
        }

        // 7. Render ke view utama dashboard siswa (Ganti nama ke 'siswa.index' jika layout blade lu ditaruh di siswa/index.blade.php)
        $viewName = view()->exists('siswa.index') ? 'siswa.index' : 'siswa.dashboard';
        
        return view($viewName, compact(
            'siswa', 'statusBulan', 'tahun', 'lunasCount',
            'totalTagihan', 'totalBayar', 'statusBulanIni', 'recentHistory', 'unreadNotif'
        ));
    }
}