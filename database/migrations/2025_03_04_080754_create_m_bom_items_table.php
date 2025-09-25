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
        Schema::create('m_bom_items', function (Blueprint $table) {
            $table->id();
            $table->integer('bom_id');
            $table->string('name');
            $table->string('supplier_name');
            $table->string('color');
            $table->string('size');
            $table->string('type');
            $table->string('uom');
            $table->decimal('quantity');
            $table->decimal('price_per_unit');
            $table->decimal('total_price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_bom_items');
    }
};
