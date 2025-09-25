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
        Schema::create('t_manufacture_production_plans_details', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('production_plan_id');
            $table->bigInteger('id_product');
            $table->bigInteger('id_mc');
            $table->string('product_name');
            $table->string('product_barcode');
            $table->integer('quantity');
            $table->date('scheduled_date');
            $table->text('notes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_manufacture_production_plans_details');
    }
};
