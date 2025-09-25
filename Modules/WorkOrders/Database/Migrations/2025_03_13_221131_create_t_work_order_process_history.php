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
        Schema::create('t_work_order_process_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('work_order_id');
            $table->string('process');
            $table->decimal('processed_qty', 10, 2);
            $table->decimal('bs_a_qty', 10, 2)->nullable();
            $table->decimal('bs_b_qty', 10, 2)->nullable();
            $table->decimal('bs_c_qty', 10, 2)->nullable();
            $table->decimal('majun_gram', 10, 2)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('processed_by');
            $table->timestamp('processed_at');
            $table->timestamps();

            // $table->foreign('work_order_id')->references('id')->on('t_work_orders');
            // $table->foreign('processed_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('');
    }
};
