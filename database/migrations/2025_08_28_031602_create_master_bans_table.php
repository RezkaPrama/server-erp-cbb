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
        Schema::create('m_ban', function (Blueprint $table) {
            $table->id();
            $table->string('brand')->nullable(); // ALEA, AME, AVERO, FATIYA, dll
            $table->string('jenis_ban'); // AL-HAJJU P BARU, ALEA KOTAK, dll
            $table->string('kode')->nullable(); // Kode produk jika ada
            $table->integer('isi_per_gepok')->default(1); // Jumlah isi per gepok
            $table->integer('min_stock')->default(0); // Minimum stock warning
            $table->string('keterangan')->nullable(); // PACKAGING, ONLINE, dll
            $table->boolean('is_active')->default(true);
            
            $table->index(['brand', 'jenis_ban']);
            $table->unique(['jenis_ban', 'kode']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_ban');
    }
};
