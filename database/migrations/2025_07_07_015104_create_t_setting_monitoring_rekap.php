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
        Schema::create('t_setting_monitoring_rekap', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_monitoring');
            $table->string('bulan_tahun')->nullable(); 

            $table->decimal('saldo_awal_dz', 10, 2)->default(0);
            $table->decimal('masuk_dari_sewing_dz', 10, 2)->default(0);
            $table->decimal('dikerjakan_setting_dz', 10, 2)->default(0);
            $table->decimal('sisa_penumpukan_saldo_akhir_dz', 10, 2)->default(0);
            $table->integer('bs')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_setting_monitoring_rekap');
    }
};
