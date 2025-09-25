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
        Schema::create('t_perencanaan', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('production_plan_id');
            $table->string('work_order_code');
            $table->date('tanggal_perencanaan');
            $table->string('status');
            $table->decimal('actual_qty_knitting');
            $table->decimal('total_actual_qty_knitting');
            $table->decimal('actual_qty_qc');
            $table->decimal('total_actual_qty_qc');
            $table->decimal('actual_qty_sewing');
            $table->decimal('total_actual_qty_sewing');
            $table->decimal('actual_qty_setting');
            $table->decimal('total_actual_qty_setting');
            $table->decimal('actual_qty_lipatan');
            $table->decimal('total_actual_qty_lipatan');
            $table->decimal('actual_qty_packing');
            $table->decimal('total_actual_qty_packing');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_perencanaan');
    }
};
