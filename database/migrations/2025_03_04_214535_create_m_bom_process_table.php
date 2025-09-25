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
        Schema::create('m_bom_process', function (Blueprint $table) {
            $table->id();
            $table->integer('id_process');
            $table->string('name');
            $table->integer('journal_cost');
            $table->integer('journal_income');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_bom_process');
    }
};
