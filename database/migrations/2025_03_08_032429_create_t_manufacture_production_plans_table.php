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
        Schema::create('t_manufacture_production_plans', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('code');
            $table->integer('id_sales_order');
            $table->integer('id_contact');
            $table->integer('total_qty');
            $table->integer('total_hpp');
            $table->date('planned_date');
            $table->enum('status',['processing','draft','completed','cancelled','production_pending','production_approved','rejected','revisi']);            $table->
            $table->string('type');
            $table->text('note');
            $table->string('status_note');
            $table->string('approved_by');
            $table->binary('updated_by');
            $table->timestamp('approved_at');
            $table->string('rejected_by');
            $table->time('rejected_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_manufacture_production_plans');
    }
};
