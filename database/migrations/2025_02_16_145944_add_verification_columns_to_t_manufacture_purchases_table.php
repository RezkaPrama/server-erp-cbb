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
        Schema::table('t_manufacture_purchases', function (Blueprint $table) {
            $table->timestamp('logistics_verified_at')->nullable()->after('note');
            $table->unsignedBigInteger('logistics_verified_by')->nullable()->after('logistics_verified_at');
            $table->timestamp('production_verified_at')->nullable()->after('logistics_verified_by');
            $table->unsignedBigInteger('production_verified_by')->nullable()->after('production_verified_at');
            $table->timestamp('finance_verified_at')->nullable()->after('production_verified_by');
            $table->unsignedBigInteger('finance_verified_by')->nullable()->after('finance_verified_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_manufacture_purchases', function (Blueprint $table) {
            $table->dropColumn([
                'logistics_verified_at',
                'logistics_verified_by',
                'production_verified_at',
                'production_verified_by',
                'finance_verified_at',
                'finance_verified_by',
            ]);
        });
    }
};
