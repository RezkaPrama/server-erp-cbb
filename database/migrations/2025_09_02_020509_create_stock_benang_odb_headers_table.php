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
        Schema::create('r_stock_benang_odb_headers', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_laporan')->unique();
            $table->enum('status', ['draft', 'final'])->default('draft');
            $table->string('created_by');
            $table->timestamp('finalized_at')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('r_stock_benang_odb_headers');
    }
};
