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
        Schema::create('r_stock_hangtag_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('header_id')->constrained('r_stock_hangtag_headers')->onDelete('cascade');
            $table->foreignId('master_hangtag_id')->constrained('m_hantag')->onDelete('cascade');
            
            // Stock quantities (dalam gepok)
            $table->integer('stok_awal_gepok')->default(0);
            $table->integer('masuk_gepok')->default(0);
            $table->integer('keluar_gepok')->default(0);
            
            // Computed fields (akan dihitung otomatis)
            // $table->integer('stok_akhir_gepok')->storedAs('stok_awal_gepok + masuk_gepok - keluar_gepok');
            // $table->integer('stok_akhir_jumlah')->storedAs('(stok_awal_gepok + masuk_gepok - keluar_gepok) * (SELECT isi_per_gepok FROM m_hantag WHERE id = master_hangtag_id)');
            $table->timestamps();

            $table->unique(['header_id', 'master_hangtag_id']);
            $table->index(['header_id']);
            $table->index(['master_hangtag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('r_stock_hangtag_details');
    }
};
