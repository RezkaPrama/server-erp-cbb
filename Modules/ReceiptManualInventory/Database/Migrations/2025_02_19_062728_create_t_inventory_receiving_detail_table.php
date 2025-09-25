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
        Schema::create('t_inventory_receiving_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inv_receiving_id')->nullable();
            $table->string('no_penerimaan', 17)->nullable();
            $table->integer('id_product')->nullable();
            $table->string('barcode', 25)->nullable();
            $table->string('product_name', 50)->nullable();
            $table->integer('qty')->nullable();
            $table->integer('quantity_pack')->nullable();
            $table->integer('quantity_pack_db')->nullable();
            $table->integer('price_pack')->nullable();
            $table->integer('quantity_pcs')->nullable();
            $table->integer('price_pcs')->nullable();
            $table->integer('sub_total')->nullable();
            $table->integer('subtotal_ps_detail')->nullable();
            $table->integer('hpp')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('t_inventory_receiving_detail');
    }
};
