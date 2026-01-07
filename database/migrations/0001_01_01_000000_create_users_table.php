<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            //$table->string('alamat');
            //$table->string('jenis_kelamin');
            $table->timestamp('password_changed_at')->nullable();
            $table->timestamp('profile_updated_at')->nullable();
            // penanda tipe user
            $table->enum('role', ['Warga', 'RT', 'Pihak Berwajib', 'Petugas Keamanan'])->default('Warga');


            // metadata token-based
            $table->timestamp('last_login_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
