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
        Schema::create('m_pembayaran_piutang', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_bayar');
            $table->string('no_penjualan');
            $table->integer('netto');
            $table->enum('metode_pembayaran',['Cash','Giro','Transfer']);
            $table->bigInteger('jumlah_bayar');
            $table->bigInteger('sisa_bayar')->nullable();
            $table->enum('status',['Lunas','Pending','Dibatalkan']);
            $table->tetx('keterangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_pembayaran_piutang');
    }
};
