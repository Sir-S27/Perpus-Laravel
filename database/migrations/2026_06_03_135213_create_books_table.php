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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('id_buku')->unique();
            $table->string('judul');
            $table->foreignId('jenis_koleksi')->nullable()->constrained('kategoris')->onDelete('set null');
            $table->string('media')->nullable();
            $table->string('pengarang');
            $table->string('penerbit');
            $table->smallInteger('tahun');
            $table->integer('cetakan')->default(1);
            $table->integer('edisi')->default(1);
            $table->enum('status', ['tersedia', 'dipinjam', 'rusak', 'hilang'])->default('tersedia');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('cover')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
