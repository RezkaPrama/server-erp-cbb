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
        Schema::create('r_stock_karung_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('header_id')->constrained('r_stock_karung_headers')->onDelete('cascade');
            $table->foreignId('master_karung_id')->constrained('m_karung')->onDelete('cascade');
            
            // Stock quantities (dalam gepok)
            $table->integer('stok_awal_gepok')->default(0);
            $table->integer('masuk_gepok')->default(0);
            $table->integer('keluar_gepok')->default(0);
            $table->timestamps();

            $table->unique(['header_id', 'master_karung_id']);
            $table->index(['header_id']);
            $table->index(['master_karung_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('r_stock_karung_details');
    }
};
