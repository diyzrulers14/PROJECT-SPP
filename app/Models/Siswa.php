<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Siswa extends Authenticatable
{
    use Notifiable;

    protected $table = 'siswa';
    
    // Primary key tabel di database tetap 'id' / 'nis' sesuai struktur lu gess
    protected $primaryKey = 'id'; 
    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $fillable = [
        'nis', 
        'nisn', 
        'nama', 
        'kelas_id', 
        'jenis_kelamin', 
        'alamat', 
        'no_hp',    
        'status',
        'password'
    ];
    
    protected $hidden = ['password', 'remember_token'];
    //protected $casts = ['password' => 'hashed'];

    // ⚡ PENYELAMAT: Ubah identifier login utama ke 'nisn' agar klop dengan Auth::guard
    public function getAuthIdentifierName(): string 
    { 
        return 'nisn'; 
    }

    public function kelas() { 
        return $this->belongsTo(\App\Models\Kelas::class, 'kelas_id');
    }
    public function pembayaran() { 
        return $this->hasMany(PembayaranSpp::class, 'nisn', 'nisn'); 
    }
}