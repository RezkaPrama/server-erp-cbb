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
        Schema::create('hutang_bank', function (Blueprint $table) {
            $table->id();
            $table->string('bank');
            $table->string('jenis');
            $table->bigInteger('nilai');
            $table->bigInteger('sisa');
            $table->bigInteger('penarikan_mutasi');
            $table->bigInteger('cicilan_pokok');
            $table->bigInteger('bunga');
            $table->bigInteger('tarikan_perbulan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hutang_bank');
    }
};
