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
        Schema::create('m_suppliers', function (Blueprint $table) {
            $table->bigIncrements('id');
            // $table->char('id_supplier', 8);
            $table->char('id_jenis_toko', 5);
            $table->char('register', 6);
            $table->string('nama', 80)->nullable();
            $table->string('alamat', 250)->nullable();
            $table->char('idkota', 3)->nullable();
            $table->char('kode_cab', 6)->nullable();
            $table->string('telepon', 50)->nullable();
            $table->string('telepon_pemilik', 50)->nullable();
            $table->char('kode_rayon', 8)->nullable();
            $table->integer('top');
            $table->string('nama_pemilik', 50)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('status', 15)->nullable();
            $table->string('blokir', 25)->default('BLOKIR ORDER TIDAK AKTIF');
            $table->string('ktp', 100)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
