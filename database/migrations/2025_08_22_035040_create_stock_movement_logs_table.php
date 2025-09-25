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
        Schema::create('r_stock_movement_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_benang_detail_id')->constrained('r_stock_benang_details');
            $table->enum('movement_type', ['masuk', 'keluar', 'adjustment']);
            $table->integer('cones')->default(0);
            $table->decimal('kg', 10, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->string('created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('r_stock_movement_logs');
    }
};
