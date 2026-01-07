<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();

            // pelapor utama (warga)
            $table->foreignId('warga_user_id')->constrained('users')->cascadeOnDelete();

            // laporan warga (form lengkap)
            $table->string('jenis_kejadian')->nullable();
            $table->text('deskripsi_kejadian')->nullable();
            $table->string('lokasi_kejadian')->nullable();
            $table->string('bukti_path')->nullable(); // optional: simpan path file

            // estafet tiap role (textarea saja)
            $table->text('laporan_rt')->nullable();
            $table->unsignedBigInteger('rt_user_id')->nullable();

            $table->text('laporan_petugas')->nullable();
            $table->unsignedBigInteger('petugas_user_id')->nullable();

            $table->text('laporan_pihak_berwajib')->nullable();
            $table->unsignedBigInteger('pihak_berwajib_user_id')->nullable();

            // enum sederhana sesuai keputusan kamu
            $table->enum('status', ['pending', 'responded'])->default('pending');

            $table->timestamps();

            $table->index(['warga_user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
