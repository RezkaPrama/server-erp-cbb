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
        Schema::create('t_manufacture_work_order_transfer_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('work_order_id');
            $table->string('from_stage', 50);
            $table->string('to_stage', 50);
            $table->decimal('qty', 10, 2);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('transferred_by');
            $table->timestamp('transferred_at');
            $table->timestamps();

            // Foreign key constraint jika diperlukan
            // $table->foreign('work_order_id')->references('id')->on('t_manufacture_work_orders');
            // $table->foreign('transferred_by')->references('id')->on('users');
       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_manufacture_work_order_transfer_history');
    }
};
