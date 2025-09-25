<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('work_order_knitting', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('production_plan_id');
            $table->string('work_order_code');
            $table->integer('work_order_id');
            $table->string('qr_code');
            $table->decimal('total_qty_plan');
            $table->decimal('actual_qty_knitting');
            $table->decimal('actual_qty_qc');
            $table->decimal('actual_qty_sewing');
            $table->decimal('actual_qty_setting');
            $table->decimal('actual_qty_lipatan');
            $table->decimal('actual_qty_packing');
            $table->decimal('total_actual_qty', 10, 2)->default(0);
            $table->decimal('total_actual_qty_qc', 10, 2)->default(0);
            $table->decimal('total_actual_qty_sewing', 10, 2)->default(0);
            $table->decimal('total_actual_qty_setting', 10, 2)->default(0);
            $table->decimal('total_actual_qty_lipatan', 10, 2)->default(0);
            $table->decimal('total_actual_qty_packing', 10, 2)->default(0);
            $table->decimal('total_bs_a_qty');
            $table->decimal('total_bs_a_qty_qc', 10, 2)->default(0);
            $table->decimal('total_bs_a_qty_sewing', 10, 2)->default(0);
            $table->decimal('total_bs_a_qty_setting', 10, 2)->default(0);
            $table->decimal('total_bs_a_qty_lipatan', 10, 2)->default(0);
            $table->decimal('total_bs_a_qty_packing', 10, 2)->default(0);
            $table->decimal('total_bs_b_qty');
            $table->decimal('total_bs_b_qty_qc', 10, 2)->default(0);
            $table->decimal('total_bs_b_qty_sewing', 10, 2)->default(0);
            $table->decimal('total_bs_b_qty_setting', 10, 2)->default(0);
            $table->decimal('total_bs_b_qty_lipatan', 10, 2)->default(0);
            $table->decimal('total_bs_b_qty_packing', 10, 2)->default(0);
            $table->decimal('total_bs_c_qty');
            $table->decimal('total_bs_c_qty_qc', 10, 2)->default(0);
            $table->decimal('total_bs_c_qty_sewing', 10, 2)->default(0);
            $table->decimal('total_bs_c_qty_setting', 10, 2)->default(0);
            $table->decimal('total_bs_c_qty_lipatan', 10, 2)->default(0);
            $table->decimal('total_bs_c_qty_packing', 10, 2)->default(0);
            $table->decimal('total_majun_gram');
            $table->decimal('total_majun_gram_qc', 10, 2)->default(0);
            $table->decimal('total_majun_gram_sewing', 10, 2)->default(0);
            $table->decimal('total_majun_gram_setting', 10, 2)->default(0);
            $table->decimal('total_majun_gram_lipatan', 10, 2)->default(0);
            $table->decimal('total_majun_gram_packing', 10, 2)->default(0);
            $table->string('warna_knitting_1');
            $table->string('warna_knitting_2');
            $table->string('warna_knitting_3');
            $table->string('status');
            $table->bigInteger('id_proses');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('note');
            $table->timestamps();
        });
    }

  
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_order_knitting');
    }
};
