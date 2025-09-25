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
    Schema::create('m_plan_machine', function (Blueprint $table) {
        $table->id();
        $table->bigInteger('plan_id');
        $table->bigInteger('machine_id');
        $table->string('pic');
        $table->string('pic_qc');
        $table->string('pic_sewing');
        $table->string('pic_setting');
        $table->string('pic_lipatan');
        $table->string('pic_packing');
        $table->integer('pic_order');
        $table->string('warna');
        $table->string('ukuran');

        $table->decimal('actual_qty_knitting');
        $table->decimal('actual_qty_qc');
        $table->decimal('actual_qty_sewing');
        $table->decimal('actual_qty_setting');
        $table->decimal('actual_qty_lipatan');
        $table->decimal('actual_qty_packing');

        $table->decimal('bs_a_qty');
        $table->decimal('bs_a_qty_qc');
        $table->decimal('bs_a_qty_sewing');
        $table->decimal('bs_a_qty_setting');
        $table->decimal('bs_a_qty_lipatan');
        $table->decimal('bs_a_qty_packing');

        $table->decimal('bs_b_qty');
        $table->decimal('bs_b_qty_qc');
        $table->decimal('bs_b_qty_sewing');
        $table->decimal('bs_b_qty_setting');
        $table->decimal('bs_b_qty_lipatan');
        $table->decimal('bs_b_qty_packing');

        $table->decimal('bs_c_qty');
        $table->decimal('bs_c_qty_qc');
        $table->decimal('bs_c_qty_sewing');
        $table->decimal('bs_c_qty_setting');
        $table->decimal('bs_c_qty_lipatan');
        $table->decimal('bs_c_qty_packing');

        $table->decimal('majun_gram');
        $table->decimal('majun_gram_qc');
        $table->decimal('majun_gram_sewing');
        $table->decimal('majun_gram_setting');
        $table->decimal('majun_gram_lipatan');
        $table->decimal('majun_gram_packing');

        // ✅ Tambahkan kolom check in & out
        $table->dateTime('check_in_knitting')->nullable();
        $table->dateTime('check_out_knitting')->nullable();

        $table->dateTime('check_in_qc')->nullable();
        $table->dateTime('check_out_qc')->nullable();

        $table->dateTime('check_in_sewing')->nullable();
        $table->dateTime('check_out_sewing')->nullable();

        $table->dateTime('check_in_setting')->nullable();
        $table->dateTime('check_out_setting')->nullable();

        $table->dateTime('check_in_lipatan')->nullable();
        $table->dateTime('check_out_lipatan')->nullable();

        $table->dateTime('check_in_packing')->nullable();
        $table->dateTime('check_out_packing')->nullable();

        $table->string('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_plan_machine');
    }
};
