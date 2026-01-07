<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas_keamanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete()
                ->unique();

            $table->string('jabatan');
            $table->string('shift_jaga');
            $table->string('instansi_petugas');
            $table->unsignedInteger('umur');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('petugas_keamanan');
    }
};
