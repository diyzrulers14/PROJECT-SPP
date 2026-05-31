<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('petugas', function (Blueprint $table) {
        $table->id('id_petugas_biodata'); // Primary key untuk tabel ini sendiri
        
        // Jembatan Kunci Asing yang kita perbaiki (diarahkan ke id_petugas di tabel users)
        $table->unsignedBigInteger('user_id');
        $table->foreign('user_id')->references('id_petugas')->on('users')->onDelete('cascade');
        
        // Kolom biodata tambahan jika ada di file aslimu (biarkan saja tetap ada)
        // Contoh:
        // $table->string('nip')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('petugas');
    }
};
