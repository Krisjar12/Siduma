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
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->enum('klasifikasi', ['aspirasi', 'pengaduan']);
            $table->string('nama')->nullable(); // nullable karena bisa anonim
            $table->string('nim')->nullable(); // nullable karena bisa anonim
            $table->boolean('is_anonim')->default(false); // untuk menandai apakah laporan anonim
            $table->string('kode_anonim')->nullable(); // kode acak untuk laporan anonim
            $table->string('judul_laporan');
            $table->text('isi_laporan');
            $table->string('lokasi_kejadian');
            $table->string('email');
            $table->string('file_pendukung')->nullable(); // file bisa kosong
            $table->string('bagian_terkait'); // foreign key ke tabel bagian_terkait
            $table->enum('status', ['checking', 'process', 'selesai', 'rejected'])->default('checking');
            $table->string('kd_laporan')->unique(); // kode laporan yang unik
            $table->timestamps();
            
            // Index untuk performa query
            $table->index(['status']);
            $table->index(['klasifikasi']);
            $table->index(['bagian_terkait']);
            $table->index(['nim']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};