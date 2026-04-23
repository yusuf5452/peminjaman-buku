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
    Schema::create('dendas', function (Blueprint $table) {
        $table->id('id_denda');
        $table->unsignedBigInteger('id_transaksi')->unique();
        $table->integer('jumlah_hari_telat');
        $table->decimal('tarif_per_hari', 10, 2);
        $table->decimal('total_denda', 10, 2);
        $table->enum('status_bayar', ['belum', 'lunas'])->default('belum');
        $table->date('tgl_bayar')->nullable();
        $table->timestamps();

        $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksis')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dendas');
    }
};
