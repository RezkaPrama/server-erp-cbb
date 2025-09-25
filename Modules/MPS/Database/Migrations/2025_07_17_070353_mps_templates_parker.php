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
        Schema::create('t_mnf_mps_parker_templates', function (Blueprint $table) {
            $table->id();
            $table->string('artikel_code'); // ME1-P2201, ME1-T2001, etc.
            $table->integer('kebutuhan_default')->default(0); // dari kolom ke-2
            $table->integer('min_stock_default')->default(0); // dari kolom ke-3
            $table->decimal('berat_gr', 8, 2)->nullable(); // dari kolom ke-4
            $table->string('jenis_benang')->nullable(); // PE 20'S
            $table->decimal('acuan_berat', 10, 2)->nullable(); // dari kolom ke-6
            $table->string('benang_warna')->nullable(); // PUTIH/HITAM/M-81/M71
            $table->decimal('benang_berat', 10, 2)->nullable(); // dari kolom ke-8
            $table->decimal('spx_pth', 10, 2)->nullable(); // dari kolom ke-9
            $table->decimal('spx_htm', 10, 2)->nullable(); // dari kolom ke-10
            $table->decimal('krt_pth', 10, 2)->nullable(); // dari kolom ke-11
            $table->decimal('krt_htm', 10, 2)->nullable(); // dari kolom ke-12
            $table->string('category')->nullable(); // ME, MP, MT, PSQ, PSH, PSM, MPR
            $table->string('sku')->nullable(); // ME, MP, MT, PSQ, PSH, PSM, MPR
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // $table->unique('artikel_code');
            // $table->index(['category', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('t_mnf_mps_parker_templates');
    }
};
