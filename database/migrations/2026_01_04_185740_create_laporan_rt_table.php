<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {

    if (Schema::hasTable('laporan_rt')) {
      return;
    }

    Schema::create('laporan_rt', function (Blueprint $table) {
      $table->engine = 'InnoDB'; 

      $table->id();

      // FK ke laporan warga
      $table->foreignId('laporan_id')
            ->constrained('laporans')
            ->cascadeOnDelete();

      // FK ke users (RT)
      $table->foreignId('rt_id')
            ->constrained('users')
            ->cascadeOnDelete();

      $table->text('deskripsi_rt');
      $table->text('saran_rt');

      $table->string('status')
            ->default('pending_keamanan');

      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('laporan_rt');
  }
};
