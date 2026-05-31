<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranSpp extends Model
{
    // ⚡ 1. Kunci Primary Key & Nama Tabel Asli Database Kelompok Lu!
    protected $table = 'pembayaran_spp';
    protected $primaryKey = 'id_pembayaran';
    
    // ⚡ 2. KALIBRASI FILLABLE: Sesuaikan nama kolom agar sinkron dengan database school_pay lu!
    protected $fillable = [
        'no_transaksi', 
        'nisn',           // Menggantikan siswa_id gess
        'id_spp',         // Menggantikan tarif_id
        'bulan_dibayar',  // Menggantikan bulan
        'tahun_dibayar',  // Menggantikan tahun
        'tgl_bayar',      // Menggantikan tanggal_bayar
        'jumlah_bayar', 
        'petugas_id',     // Menggantikan petugas_id
        'status',
    ];

    // ⚡ 3. KALIBRASI RELASI SISWA: Ikat menggunakan 'nisn' sebagai Foreign Key & Local Key
    public function siswa() 
    { 
        return $this->belongsTo(Siswa::class, 'nisn', 'nisn'); 
    }

    // ⚡ 4. KALIBRASI RELASI PETUGAS: Menggunakan 'id_petugas' agar kwitansi PDF gak eror "nama on null" lagi gess!
    public function petugas() 
    { 
        return $this->belongsTo(User::class, 'petugas_id', 'id'); 
        // Catatan: Jika kelompok lu memakai model User untuk petugas, ganti Petugas::class menjadi User::class gess
    }

    // ⚡ 5. Auto Generator Nomor Transaksi Premium
    public static function generateNoTransaksi(): string
    {
        $date = now()->format('Ymd');
        $last = static::whereDate('created_at', today())->count() + 1;
        return 'SPP-' . $date . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }

    // ⚡ 6. Accessor untuk Mengubah Angka Bulan Menjadi Teks Indonesia (Penyelamat halaman Blade)
    public function getNamaBulanAttribute(): string
    {
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        // Karena di controller kamu menyimpannya sebagai "Januari", "Februari" (String), 
        // bukan angka, maka logika ini harus disesuaikan:
        return $this->bulan_dibayar; 
    }
}