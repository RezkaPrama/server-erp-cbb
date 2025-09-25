<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('t_mnf_mps_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mps_id')->constrained('t_mnf_mps')->onDelete('cascade');
            $table->string('artikel'); // Kode artikel
            $table->integer('kebutuhan'); // Kebutuhan produksi
            $table->integer('min_stock'); // Minimum stock
            $table->decimal('berat_gr', 8, 2); // Berat dalam gram dari m_product.weight
            $table->string('jenis_benang', 20)->default("PE 20\'S"); // Jenis benang
            $table->decimal('acuan_berat', 10, 2); // Hasil perhitungan otomatis
            $table->string('benang_warna', 20)->default('PUTIH'); // Warna benang
            $table->decimal('benang_berat', 10, 2); // Hasil perhitungan otomatis
            $table->decimal('spx_pth', 10, 2)->default(0); // SPX PTH
            $table->decimal('spx_htm', 10, 2)->default(0); // SPX HTM
            $table->decimal('krt_pth', 10, 2)->default(0); // KRT PTH
            $table->decimal('krt_htm', 10, 2)->default(0); // KRT HTM
            $table->timestamps();
            
            $table->index(['mps_id', 'artikel']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('t_mnf_mps_items');
    }
};
