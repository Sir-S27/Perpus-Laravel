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
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('transaksi_code');
            $table->foreign('transaksi_code')->references('transaksi_code')->on('transaksi')->onDelete('cascade');
            $table->foreignId('id_buku')->constrained('books')->onDelete('cascade');
            $table->date('tgl_kembali')->nullable();
            $table->decimal('total_denda', 10, 2)->default(0);
            $table->enum('status_buku', ['dipinjam', 'kembali', 'rusak', 'hilang'])->default('dipinjam');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};
