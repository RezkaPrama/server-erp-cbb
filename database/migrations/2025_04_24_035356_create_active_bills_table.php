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
        Schema::create('t_crm_active_bills', function (Blueprint $table) {
            $table->id();
            $table->string('cabang');
            $table->string('regional');
            $table->string('rayon');
            $table->string('pic_penagihan');
            $table->string('bulan_sampai_di_toko');
            $table->integer('tahun_sampai_di_toko');
            $table->date('tanggal_sampai_di_toko');
            $table->string('jenis_transaksi');
            $table->string('kode_pelanggan');
            $table->string('nama_pelanggan');
            $table->string('bulan_faktur');
            $table->integer('tahun_faktur');
            $table->string('no_faktur');
            $table->decimal('total', 15, 2);
            $table->decimal('piutang_fisik', 15, 2);
            $table->integer('top');
            $table->integer('aging');
            $table->date('duedate');
            $table->string('status');
            $table->string('priority');
            $table->string('status_faktur');
            $table->text('keterangan')->nullable();
            $table->string('bulan_duedate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_crm_active_bills');
    }
};
