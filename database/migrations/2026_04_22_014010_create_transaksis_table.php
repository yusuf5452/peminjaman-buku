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
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id('id_transaksi');
        $table->unsignedBigInteger('user_id'); // Referensi ke Siswa yang pinjam
        $table->unsignedBigInteger('admin_id'); // Referensi ke Admin yang proses
        $table->unsignedBigInteger('id_buku');
        
        $table->date('tgl_pinjam');
        $table->date('tgl_kembali_rencana');
        $table->date('tgl_kembali_aktual')->nullable();
        $table->enum('status', ['pending', 'dipinjam', 'kembali', 'terlambat'])->default('pending');
        $table->text('keterangan')->nullable();
        $table->timestamps();

        // Foreign Keys
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('id_buku')->references('id_buku')->on('bukus')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
