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
        Schema::create('t_mnf_mps', function (Blueprint $table) {
            $table->id();
            $table->string('period_month', 7); // Format: YYYY-MM
            $table->date('period_date');
            $table->string('status')->default('Draft'); // Draft, Active, Closed
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
            
            $table->index(['period_month', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('t_mnf_mps');
    }
};
