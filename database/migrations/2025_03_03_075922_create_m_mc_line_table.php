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
        Schema::create('m_mc_line', function (Blueprint $table) {
            $table->id();
            $table->longText('id_brand');
            $table->string('type_mc');
            $table->integer('volume_month');
            $table->integer('volume_day');
            $table->integer('capacity');
            $table->longText('akronim_product');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_mc_line');
    }
};
