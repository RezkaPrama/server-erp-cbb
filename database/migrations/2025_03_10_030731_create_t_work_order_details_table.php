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
        Schema::create('t_work_order_details', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('work_order_id');
            $table->string('product_name');
            $table->bigInteger('id_product');
            $table->string('product_barcode');
            $table->integer('qty_plan');
            $table->bigInteger('qty_knitting');
            $table->bigInteger('qty_qc');
            $table->bigInteger('qty_sewing');
            $table->bigInteger('qty_setting');
            $table->bigInteger('qty_lipatan');
            $table->bigInteger('qty_packing');
            $table->date('scheduled_date');
            $table->string('notes');
            $table->integer('shift');
            $table->bigInteger('bs_a_qty');
            $table->bigInteger('bs_b_qty');
            $table->bigInteger('bs_c_qty');
            $table->decimal('majun_gram');
            $table->bigInteger('bs_a_qty_qc');
            $table->bigInteger('bs_b_qty_qc');
            $table->bigInteger('bs_c_qty_qc');
            $table->decimal('majun_gram_qc');
            $table->bigInteger('transferred_qty');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_work_order_details');
    }
};
