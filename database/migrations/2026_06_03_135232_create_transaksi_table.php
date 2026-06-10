<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('transaksi_code')->unique();
            $table->foreignId('id_anggota')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_petugas')->constrained('users')->onDelete('cascade');
            $table->date('tgl_pinjam');
            $table->date('tgl_batas');
            $table->foreignId('id_kebijakan')->constrained('kebijakan')->onDelete('cascade');
            $table->enum('status', ['dipinjam', 'selesai'])->default('dipinjam');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
