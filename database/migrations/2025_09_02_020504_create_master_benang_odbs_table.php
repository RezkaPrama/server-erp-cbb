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
        Schema::create('m_benang_odb', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_benang')->index();
            $table->string('warna');
            $table->string('supplier');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['jenis_benang', 'warna', 'supplier']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_benang_odb');
    }
};
