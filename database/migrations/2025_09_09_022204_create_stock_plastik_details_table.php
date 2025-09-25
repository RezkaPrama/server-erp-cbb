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
        Schema::create('r_stock_plastik_details', function (Blueprint $table) {
            $table->id();
             $table->foreignId('header_id')->constrained('r_stock_plastik_headers')->onDelete('cascade');
            $table->foreignId('master_plastik_id')->constrained('m_plastik');
            
            // Stock Awal
            $table->integer('stok_awal_cones')->default(0);
            $table->decimal('stok_awal_kg', 10, 2)->default(0);
            
            // Masuk Supplier
            $table->integer('masuk_supplier_cones')->default(0);
            $table->decimal('masuk_supplier_kg', 10, 2)->default(0);
            
            // Pengeluaran
            $table->integer('pengeluaran_cones')->default(0);
            $table->decimal('pengeluaran_kg', 10, 2)->default(0);
            
            // Stock Akhir (Calculated)
            $table->integer('stok_akhir_cones')->default(0);
            $table->decimal('stok_akhir_kg', 10, 2)->default(0);
            $table->string('keterangan')->default(null);
            $table->timestamps();

             $table->unique(['header_id', 'master_plastik_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('r_stock_plastik_details');
    }
};
