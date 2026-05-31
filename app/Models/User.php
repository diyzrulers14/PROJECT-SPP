<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'petugas'; // 👈 PASTIIN INI NAMA TABEL DI PHP_MY_ADMIN
    protected $primaryKey = 'id_petugas'; // 👈 SESUAIKAN DENGAN PRIMARY KEY DI DB
    
    // Matikan timestamp kalau di tabel petugas lu gak ada kolom created_at/updated_at
    // public $timestamps = false; 

    protected $fillable = ['username', 'password', 'nama_petugas', 'role'];
}