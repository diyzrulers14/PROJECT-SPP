<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Siswa;

class AuthController extends Controller
{
    // 1. Menampilkan Halaman Login Staff (Admin & Petugas)
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        // Jika siswa sudah login lewat guard-nya, langsung lempar ke dashboard siswa
        if (Auth::guard('siswa')->check()) {
            return redirect()->route('siswa.dashboard');
        }
        return view('auth.login'); 
    }

    // 2. Memproses Logika Login Staff (Admin & Petugas)
    public function login(Request $request)
    {
        $user = \App\Models\User::where('username', $request->username)->first();

        // Pengecekan password manual tanpa hashing sesuai database lu gess
        if ($user && $request->password == $user->password) {
            
            \Illuminate\Support\Facades\Auth::login($user);
            
            if (\Illuminate\Support\Facades\Auth::check()) {
                return redirect('/dashboard');
            }
        }

        return back()->withErrors(['username' => 'Username atau password salah!']);
    }
// 3. Memproses Login Siswa Menggunakan NISN & Password Asli dari Tabel Siswa
    public function loginSiswa(Request $request)
    {
        $request->validate([
            'nisn'     => 'required|string',
            'password' => 'required|string',
        ], [
            'nisn.required'     => 'NISN wajib diisi!',
            'password.required' => 'Password wajib diisi!',
        ]);

        // A. Ambil data siswa mentah berdasarkan NISN
        $siswa = \App\Models\Siswa::where('nisn', $request->nisn)->first();

        if ($siswa) {
            $loginSukses = false;

            // B. AMAN 100%: Cek teks mentah terlebih dahulu untuk menghindari crash Bcrypt!
            if ($request->password === $siswa->password) {
                \Illuminate\Support\Facades\Auth::guard('siswa')->login($siswa, $request->remember);
                $loginSukses = true;
            } 
            // C. Jalur Alternatif: Jika password di DB sudah di-hash (panjang string hash biasanya 60 karakter)
            elseif (strlen($siswa->password) >= 60 && \Illuminate\Support\Facades\Hash::check($request->password, $siswa->password)) {
                \Illuminate\Support\Facades\Auth::guard('siswa')->login($siswa, $request->remember);
                $loginSukses = true;
            }

            // D. Eksekusi masuk ke dashboard jika sukses
            if ($loginSukses) {
                $request->session()->regenerate();
                
                // Mencegah rute error jika penamaan di web.php kelompok berbeda
                $routeRedirect = \Illuminate\Support\Facades\Route::has('siswa.dashboard') ? 'siswa.dashboard' : 'dashboard';
                
                return redirect()->route($routeRedirect)
                    ->with('success', 'Selamat datang, ' . $siswa->nama . '!');
            }
        }

        // E. Kembalikan error jika gagal matching data
        return back()->withErrors([
            'loginError' => 'Nomor NISN atau Password yang kamu masukkan salah / tidak cocok.',
        ])->withInput();
    }

    // 4. Menampilkan Halaman Dashboard Berdasarkan Role
    public function dashboard()
    {
        $user = Auth::user();
        
        // Jaga-jaga kalau yang buka rute dashboard utama ini adalah guard siswa
        if (!$user && Auth::guard('siswa')->check()) {
            return redirect()->route('siswa.dashboard');
        }

        if (!$user) {
            return redirect()->route('login');
        }
        
        if ($user->role === 'admin') {
            // A. STATISTIK MASTER ADMIN
            $totalSiswa = \App\Models\Siswa::count();
            $totalPetugas = \App\Models\User::where('role', 'petugas')->count(); 
            $activeStaff = \App\Models\User::where('role', 'petugas')->count(); 
            $totalKelas = \App\Models\Kelas::count();
            $totalSpp = \App\Models\TarifSpp::count(); 

            // B. HITUNG PENDAPATAN BULANAN ADMIN
            $monthlyRevenue = \App\Models\PembayaranSpp::whereMonth('tgl_bayar', now()->month)
                                                        ->whereYear('tgl_bayar', now()->year)
                                                        ->sum('jumlah_bayar');

            // C. AMBIL 5 TRANSAKSI TERBARU ADMIN
            $transaksiTerbaru = \App\Models\PembayaranSpp::orderBy('tgl_bayar', 'desc')->take(5)->get();

            // D. HITUNG PENDAPATAN TAHUNAN ADMIN (12 BULAN)
            $yearlyData = [];
            for ($month = 1; $month <= 12; $month++) {
                $yearlyData[] = \App\Models\PembayaranSpp::whereYear('tgl_bayar', now()->year)
                                                            ->whereMonth('tgl_bayar', $month)
                                                            ->sum('jumlah_bayar');
            }

            // E. HITUNG DATA 6 BULAN TERAKHIR SECARA DINAMIS
            $sixMonthData = [];
            for ($i = 5; $i >= 0; $i--) {
                $bulanTarget = now()->subMonths($i);
                $sixMonthData[] = \App\Models\PembayaranSpp::whereYear('tgl_bayar', $bulanTarget->year)
                                                                ->whereMonth('tgl_bayar', $bulanTarget->month)
                                                                ->sum('jumlah_bayar');
            }

            return view('admin.dashboard.index', compact(
                'user', 'totalSiswa', 'totalPetugas', 'activeStaff', 'totalKelas', 'totalSpp',
                'monthlyRevenue', 'transaksiTerbaru', 'yearlyData', 'sixMonthData'
            )); 
            
        } elseif ($user->role === 'petugas') {
            // ⚡ PROSES DATA UNTUK DASHBOARD PETUGAS (STAFF PORTAL)
            $id_petugas = $user->id_petugas;

            // Hitung data transaksi harian oleh petugas ini gess
            $hariIni = \App\Models\PembayaranSpp::where('petugas_id', $id_petugas)
                ->whereDate('tgl_bayar', now()->toDateString())
                ->get();

            $jumlahHariIni = $hariIni->count();
            $totalHariIni  = $hariIni->sum('jumlah_bayar');
            $totalSiswa    = \App\Models\Siswa::count() ?: 1;

            // Tarik 5 transaksi terbaru milik petugas ini untuk activity feed
            $recentActivity = \App\Models\PembayaranSpp::with(['siswa.kelas'])
                ->where('petugas_id', $id_petugas)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get()
                ->map(function($t) {
                    $namaBulanList = [
                        1=>'Januari','Februari','Maret','April','Mei','Juni',
                        'Juli','Agustus','September','Oktober','November','Desember'
                    ];
                    $t->total_bayar = $t->jumlah_bayar;
                    $t->nama_bulan  = $namaBulanList[$t->bulan_dibayar] ?? 'Januari';
                    $t->tahun       = $t->tahun_dibayar;
                    $t->status      = 'lunas'; 
                    return $t;
                });

            return view('petugas.dashboard', compact(
                'user', 'hariIni', 'jumlahHariIni', 'totalHariIni', 'totalSiswa', 'recentActivity'
            ));         
        }

        Auth::logout();
        return redirect()->route('login')->withErrors(['loginError' => 'Role tidak dikenali.']);
    }

    // 5. Memproses Logika Logout
    public function logout(Request $request)
    {
        // Sekarang ini dijamin 100% jalan karena class Auth sudah dikenal gess!
        Auth::logout();
        Auth::guard('siswa')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Kamu telah berhasil keluar sistem.');
    }
}