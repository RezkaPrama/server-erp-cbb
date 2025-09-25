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
        // Tabel untuk menyimpan data monitoring sewing
        Schema::create('t_sewing_monitoring_rekap', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_monitoring');
            $table->string('periode')->nullable(); // Contoh: "JUNI 2025"

            $table->decimal('saldo_awal_bagus', 10, 2)->nullable();
            $table->string('saldo_awal_bagus_unit')->nullable(); // Dz, Pcs, dll
            $table->decimal('masuk_dari_qc_produksi', 10, 2)->nullable();
            $table->string('masuk_dari_qc_unit')->nullable();
            $table->decimal('dikerjakan_sewing_produksi', 10, 2)->nullable();
            $table->string('dikerjakan_sewing_unit')->nullable();
            $table->decimal('sisa_penumpukan_saldo_akhir', 10, 2)->nullable();
            $table->string('sisa_penumpukan_unit')->nullable();
            $table->decimal('sisa_bagus', 10, 2)->nullable();
            $table->string('sisa_bagus_unit')->nullable();
            $table->decimal('wudhu', 10, 2)->nullable();
            $table->string('wudhu_unit')->nullable();
            $table->decimal('bs_sewing', 10, 2)->nullable();
            $table->string('bs_sewing_unit')->nullable();
            $table->decimal('qc', 10, 2)->nullable();
            $table->string('qc_unit')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Tabel untuk detail item monitoring
        // Schema::create('t_sewing_monitoring_rekap_details', function (Blueprint $table) {
        //     $table->id();
        //     // $table->foreignId('sewing_monitoring_id')->constrained()->onDelete('cascade');  
        //     $table->bigInteger('sewing_monitoring_id')->unsigned();
        //     $table->integer('no_urut');
        //     $table->decimal('saldo_awal_bagus', 10, 2)->nullable();
        //     $table->string('saldo_awal_bagus_unit')->nullable(); // Dz, Pcs, dll
        //     $table->decimal('masuk_dari_qc_produksi', 10, 2)->nullable();
        //     $table->string('masuk_dari_qc_unit')->nullable();
        //     $table->decimal('dikerjakan_sewing_produksi', 10, 2)->nullable();
        //     $table->string('dikerjakan_sewing_unit')->nullable();
        //     $table->decimal('sisa_penumpukan_saldo_akhir', 10, 2)->nullable();
        //     $table->string('sisa_penumpukan_unit')->nullable();
        //     $table->decimal('sisa_bagus', 10, 2)->nullable();
        //     $table->string('sisa_bagus_unit')->nullable();
        //     $table->decimal('wudhu', 10, 2)->nullable();
        //     $table->string('wudhu_unit')->nullable();
        //     $table->decimal('bs_sewing', 10, 2)->nullable();
        //     $table->string('bs_sewing_unit')->nullable();
        //     $table->decimal('qc', 10, 2)->nullable();
        //     $table->string('qc_unit')->nullable();
        //     $table->text('keterangan')->nullable();
        //     $table->timestamps();

        //     $table->foreign('sewing_monitoring_id')->references('id')->on('t_sewing_monitoring_rekap')->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_sewing_monitoring_rekap');
        // Schema::dropIfExists('t_sewing_monitoring_rekap_details');
    }
};
