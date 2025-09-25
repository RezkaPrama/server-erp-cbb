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
        Schema::create('t_bom_spk', function (Blueprint $table) {
            $table->id();
            $table->integer('id_prod_plan');
            $table->string('karet_1_panjang');
            $table->string('karet_1_putaran');
            $table->string('karet_1_lebar');
            $table->string('karet_1_tarikan');
            $table->string('karet_2_panjang')->nullable();
            $table->string('karet_2_putaran')->nullable();
            $table->string('karet_2_lebar')->nullable();
            $table->string('karet_2_tarikan')->nullable();
            $table->string('body_1_panjang');
            $table->string('body_1_putaran');
            $table->string('body_1_lebar');
            $table->string('body_1_tarikan');
            $table->string('body_2_panjang');
            $table->string('body_2_putaran');
            $table->string('body_2_lebar');
            $table->string('body_2_tarikan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_bom_spk');
    }
};
