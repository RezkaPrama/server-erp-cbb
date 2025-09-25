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
        Schema::create('t_inventory_stock_current', function (Blueprint $table) {
            $table->increments('id_stock');
            $table->unsignedInteger('id_warehouse');
            $table->unsignedInteger('id_product');
            $table->decimal('current_quantity_pack', 10, 2)->default(0.00);
            $table->decimal('current_quantity_pcs', 10, 2)->default(0.00);
            $table->dateTime('last_updated')->useCurrent()->useCurrentOnUpdate();
            $table->bigInteger('bs_a_qty')->nullable();
            $table->bigInteger('bs_b_qty')->nullable();
            $table->bigInteger('bs_c_qty')->nullable();
            $table->decimal('majun_gram', 10, 2)->nullable();
            $table->string('status', 50)->nullable();
            $table->unique(['id_warehouse', 'id_product'], 'unique_warehouse_product');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_inventory_stock_currents');
    }
};
