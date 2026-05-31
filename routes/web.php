<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SppController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\HistoryController;
use App\Http\Controllers\Siswa\BantuanController;
use App\Http\Controllers\Siswa\NotificationController;
use App\Http\Controllers\Siswa\ProfileController;

// 1. Rute Otomatis (Sekaligus memberi nama 'landing' agar file login-siswa tidak eror)
Route::get('/', function () {
    return redirect()->route('login');
})->name('landing'); 

// ======================================================================
// KELOMPOK GUEST (Belum Login)
// ======================================================================
Route::middleware('guest')->group(function () {
    // 🔑 Login Staff (Admin & Petugas)
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post'); 

    // ⚡ PENYELAMAT: Rute bayangan biar AuthController lu gak crash nyari 'login.admin'
    Route::get('/login-admin', [AuthController::class, 'showLogin'])->name('login.admin');

    // 🎒 Jalur Login Khusus Siswa
    // 🎒 Jalur Login Khusus Siswa
    Route::get('/login-siswa', function() {
        return view('auth.login-siswa'); // ⚡ SAKTI: Kurungnya udah diposisikan dengan benar gess!
    })->name('login.siswa');
    Route::post('/login-siswa', [AuthController::class, 'loginSiswa'])->name('login.siswa.post');
});

// ======================================================================
// ⚡ JALUR LOGOUT GLOBAL (Bebas Middleware Supaya Siswa & Staff Bisa Akses)
// ======================================================================
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ======================================================================
// KELOMPOK AUTH STAFF: ADMIN & PETUGAS (Guard Bawaan 'web')
// ======================================================================
Route::middleware('auth')->group(function () {
    
    // FIX: Jalur logout duplikat di sini sudah dihapus agar tidak bentrok dengan portal siswa!
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // ------------------------------------------------------------------
    // KHUSUS ROLE: ADMIN
    // ------------------------------------------------------------------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
        
        // RUTE PENYELAMAT
        Route::get('/bypass-admin', function () {
            $user = \App\Models\User::where('username', 'admin')->first();
            \Illuminate\Support\Facades\Auth::login($user);
            return redirect()->route('admin.dashboard');
        });

        // Cetak ID Card Siswa
        Route::get('/siswa/id-card/{siswa}', [SiswaController::class, 'idCard'])->name('siswa.id-card');

        // CRUD Resource
        Route::resource('petugas', PetugasController::class);
        Route::resource('siswa', SiswaController::class);
        Route::resource('kelas', KelasController::class);
        Route::resource('spp', SppController::class);

        // Fitur Transaksi Pembayaran Admin
        Route::get('/transaksi', [PembayaranController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/cari-siswa', [PembayaranController::class, 'cariSiswa'])->name('transaksi.cari-siswa');
        Route::post('/transaksi/store', [PembayaranController::class, 'store'])->name('transaksi.store');

        // History Pembayaran Admin
        Route::get('/history', [PembayaranController::class, 'history'])->name('history.index');
        Route::get('/history/preview', [PembayaranController::class, 'preview'])->name('history.preview');
        Route::get('/history/pdf', [PembayaranController::class, 'exportPdf'])->name('history.pdf');

        // Profile
        Route::get('/profile', [PetugasController::class, 'profile'])->name('profile');

        // Rute dummy pelengkap template premium admin gess
        Route::get('/search', function() { return response()->json([]); })->name('search');
        Route::get('/notifications', function() { return response()->json([]); })->name('notifications');
        Route::get('/laporan/excel-siswa', function() { return response()->json(['message' => 'Fitur Cetak Excel Siswa Sedang Disiapkan!']); })->name('laporan.excel-siswa');
        Route::post('/siswa/import', function() { return redirect()->back()->with('success', 'Fitur Import Siswa Sedang Disiapkan!'); })->name('siswa.import');
        Route::post('/petugas/import', function() { return redirect()->back(); })->name('petugas.import');
        Route::get('/laporan/pdf-siswa', function() { return response()->json([]); })->name('laporan.pdf-siswa');
        Route::get('/laporan/excel-petugas', function() { return response()->json([]); })->name('laporan.excel-petugas');
        Route::get('/laporan/pdf-petugas', function() { return response()->json([]); })->name('laporan.pdf-petugas');
    });

    // ------------------------------------------------------------------
    // KHUSUS ROLE: PETUGAS (STAFF PORTAL)
    // ------------------------------------------------------------------
    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/transaksi', [PembayaranController::class, 'index'])->name('transaksi');
        Route::post('/transaksi/store', [PembayaranController::class, 'store'])->name('transaksi.store');
        Route::get('/transaksi/cari-siswa', [PembayaranController::class, 'cariSiswa'])->name('cari-siswa');
        Route::get('/history', [PembayaranController::class, 'history'])->name('history');
        Route::get('/profile', [AuthController::class, 'dashboard'])->name('profile'); 

        Route::get('/search', function() { return response()->json([]); })->name('search');
        Route::get('/notifications', function() { return response()->json([]); })->name('notifications');
    });
});


// ======================================================================
// 🔒 KHUSUS PORTAL SISWA (Menggunakan Guard 'siswa' Agar Gak Bentrok)
// ======================================================================
Route::middleware('auth:siswa')->prefix('siswa')->name('siswa.')->group(function () {
    
    // 📊 1. Dashboard Utama Siswa
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 🕐 2. History Pembayaran (Halaman Riwayat & Cetak)
    Route::get('/history', [HistoryController::class, 'index'])->name('history');
    
    // ❓ 3. Halaman Bantuan
    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan');

    // 👤 4. Halaman Profil Saya
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil');

    // 🔔 5. Fitur Dropdown Notifikasi Topbar
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');

    // 🔍 6. Rute Pencarian (Optional Pendukung Layout)
    Route::get('/search', function() { return response()->json([]); })->name('search');

    // ⚡ Rute unduh kwitansi PDF portal siswa
    Route::get('/kwitansi/{pembayaran}', [HistoryController::class, 'kwitansiPdf'])->name('kwitansi');
});