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
        Schema::create('m_bom_headers', function (Blueprint $table) {
            $table->id();
            $table->integer('product_id');
            $table->string('bahan_benang');
            $table->integer('size');
            $table->integer('silinder');
            $table->string('brand');
            $table->decimal('berat_acuan');
            $table->string('benang_1');
            $table->string('benang_2');
            $table->string('benang_3');
            $table->string('supplier_benang_1');
            $table->string('supplier_benang_2');
            $table->string('supplier_benang_3');
            $table->decimal('total_production_cost');
            $table->decimal('production_cost');
            $table->decimal('marketing_cost');
            $table->decimal('hpp');
            $table->decimal('bs_5');
            $table->decimal('bs_3');
            $table->decimal('bs_2');
            $table->decimal('hpp_without_bs');
            $table->decimal('selling_price');
            $table->decimal('barcode_pricing');
            $table->decimal('barcode_pricing_70');
            $table->decimal('price_pcs');
            $table->decimal('profit_margin');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_bom_headers');
    }
};
