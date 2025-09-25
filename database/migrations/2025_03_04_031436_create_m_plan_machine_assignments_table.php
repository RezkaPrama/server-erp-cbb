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
        Schema::create('m_plan_machine_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plan_id');
            $table->unsignedBigInteger('machine_id');
            $table->string('pic')->nullable();
            $table->timestamps();

            // $table->foreign('plan_id')->references('id')->on('t_manufacture_production_plans')->onDelete('cascade');
            // $table->foreign('machine_id')->references('id')->on('m_mc')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_plan_machine_assignments');
    }
};
