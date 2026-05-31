<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_spp', function (Blueprint $table) {
            $table->id('id_pembayaran'); // Menggunakan id_pembayaran sesuai skema bulanan
        
            // Jembatan Kunci Asing ke tabel Users (diarahkan ke id_petugas)
            $table->unsignedBigInteger('petugas_id');
            $table->foreign('petugas_id')->references('id_petugas')->on('users')->onDelete('restrict');
        
            // Kolom lainnya bawaan sekolahmu (contoh standar UKK)
            $table->string('nisn', 10);
            $table->date('tgl_bayar');
            $table->string('bulan_dibayar', 8);
            $table->string('tahun_dibayar', 4);
            $table->unsignedBigInteger('id_spp');
            $table->integer('jumlah_bayar');
            $table->timestamps();
        
            // Jika di file aslimu ada relasi ke siswa atau spp, biarkan saja tetap ada di bawahnya, misal:
            // $table->foreign('nisn')->references('nisn')->on('siswa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_spp');
    }
};
