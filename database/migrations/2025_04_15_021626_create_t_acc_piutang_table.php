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
        Schema::create('t_acc_piutang', function (Blueprint $table) {
            $table->id();
            $table->string('no_piutang');
            $table->string('no_penjualan');
            $table->date('tgl_terima');
            $table->date('tgl_input_penjualan');
            $table->char('periode');
            $table->char('idemployee');
            $table->char('id_cust');
            $table->string('j_transaksi');
            $table->integer('bruto');
            $table->integer('diskon1');
            $table->integer('diskon2');
            $table->integer('netto');
            $table->integer('hpp');
            $table->string('stpiutang');
            $table->string('status_posting');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_acc_piutang');
    }
};
