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
        Schema::create('m_warehouse', function (Blueprint $table) {
            $table->increments('id_warehouse');
            $table->string('code', 16);
            $table->string('name', 128);
            $table->text('address')->nullable();
            $table->string('phone', 25)->default('-')->nullable();
            $table->string('latitude', 50)->nullable();
            $table->string('longitude', 50)->nullable();
            $table->enum('status', ['Active', 'Non Active'])->nullable();
            $table->integer('warehouse_produksi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_warehouses');
    }
};
