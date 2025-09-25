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
        Schema::create('t_inventory_stock_mutasi', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('id_product')->nullable();
            $table->string('barcode', 25)->nullable();
            $table->string('product_name', 50)->nullable();
            $table->integer('qty_before')->nullable();
            $table->integer('qty')->nullable();
            $table->integer('in1')->nullable();
            $table->integer('out1')->nullable();
            $table->integer('saldo')->nullable();
            $table->string('trans_type', 50)->nullable();
            $table->string('trans_no', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_inventory_stock_mutasi');
    }
};
