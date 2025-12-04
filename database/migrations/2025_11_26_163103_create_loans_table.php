<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke User dan Buku (Foreign Keys)
            // Jika user/buku dihapus, data peminjaman ikut terhapus (cascade)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            
            $table->date('tgl_pinjam');
            $table->date('tgl_jatuh_tempo'); 
            $table->date('tgl_kembali')->nullable(); 
            
            $table->decimal('denda', 10, 2)->default(0);
            $table->enum('status_denda', ['lunas', 'belum_lunas'])->default('lunas');
            
            $table->enum('status', ['dipinjam', 'kembali'])->default('dipinjam');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};