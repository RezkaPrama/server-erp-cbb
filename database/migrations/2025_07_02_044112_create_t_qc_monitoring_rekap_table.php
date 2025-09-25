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
        Schema::create('t_qc_monitoring_rekap', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_monitoring');
            $table->string('bulan_tahun', 20); // contoh: "JUNI 2025"
            $table->unsignedBigInteger('work_order_id');
            $table->string('work_order_code');
            $table->decimal('knit_qty', 10, 2)->default(0);
            $table->decimal('saldo_awal', 10, 2)->default(0);
            $table->decimal('masuk_qty', 10, 2)->default(0);
            $table->decimal('proses_qty', 10, 2)->default(0);
            $table->decimal('sisa_qty', 10, 2)->default(0);
            $table->decimal('dz_qty', 10, 2)->default(0);
            $table->string('keterangan')->nullable();
            $table->string('pic_qc', 100)->nullable();
            $table->integer('shift')->nullable();
            $table->timestamps();

            // $table->foreign('work_order_id')->references('id')->on('t_manufacture_work_orders')->onDelete('cascade');
            // $table->index(['tanggal_monitoring', 'work_order_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_qc_monitoring_rekap');
    }
};
