<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TarifSpp extends Model
{
    use HasFactory;

    // Pastikan nama tabelnya sesuai dengan database lu
    protected $table = 'tarif_spp'; 

    // 🔴 UPDATE BAGIAN INI: Daftarkan nama_tarif & keterangan agar tidak diblokir Laravel
    protected $fillable = [
        'nama_tarif',   // 👈 WAJIB DITAMBAHKAN
        'nominal',
        'tahun_ajaran',
        'keterangan',   // 👈 WAJIB DITAMBAHKAN
        'is_aktif'
    ];
}