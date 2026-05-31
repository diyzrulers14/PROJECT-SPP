<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    protected $table = 'petugas';
    protected $fillable = [
    'nama_lengkap', 'username', 'password', 'email', 'jabatan', 'no_hp',
    ];

    public function user() { return $this->belongsTo(User::class); }
}
