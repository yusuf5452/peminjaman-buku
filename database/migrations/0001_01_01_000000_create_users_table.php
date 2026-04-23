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
    Schema::create('users', function (Blueprint $table) {
        $table->id(); // PK bawaan Laravel
        $table->string('name', 100);
        $table->string('email')->unique();
        $table->string('username', 50)->unique()->nullable();
        $table->string('password');
        
        // Kolom Role (Pembeda Admin & Siswa)
        $table->enum('role', ['admin', 'siswa'])->default('siswa');
        
        // Kolom spesifik Siswa (dibuat nullable karena Admin tidak butuh ini)
        $table->string('nis', 20)->unique()->nullable();
        $table->string('kelas', 20)->nullable();
        $table->enum('status_anggota', ['aktif', 'nonaktif'])->default('aktif')->nullable();
        $table->date('tgl_daftar')->nullable();

        $table->timestamp('email_verified_at')->nullable();
        $table->rememberToken();
        $table->timestamps();
    });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
