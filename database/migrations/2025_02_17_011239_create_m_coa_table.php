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
        Schema::create('m_coa', function (Blueprint $table) {
            $table->id('id_coa');
            $table->integer('id_coa_category');
            $table->integer('parent_id');
            $table->string('code');
            $table->string('name');
            $table->enum('status',['Draft','Aktif']);
            $table->text('description');
            $table->decimal('balance');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_coa');
    }
};
