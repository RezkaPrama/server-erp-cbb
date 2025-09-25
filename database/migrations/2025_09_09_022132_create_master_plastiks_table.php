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
        Schema::create('m_plastik', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_plastik')->index();
            $table->string('warna')->default(null);
            $table->string('supplier')->default(null);
            $table->string('ukuran')->default(null);
            $table->string('keterangan')->default(null);
            $table->integer('min_stock')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

             $table->unique(['jenis_plastik', 'warna', 'supplier']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_plastik');
    }
};
