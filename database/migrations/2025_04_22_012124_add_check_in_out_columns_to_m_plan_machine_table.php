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
        Schema::table('m_plan_machine', function (Blueprint $table) {
            $table->dateTime('check_in_knitting')->nullable()->after('majun_gram_packing');
            $table->dateTime('check_out_knitting')->nullable()->after('check_in_knitting');

            $table->dateTime('check_in_qc')->nullable()->after('check_out_knitting');
            $table->dateTime('check_out_qc')->nullable()->after('check_in_qc');

            $table->dateTime('check_in_sewing')->nullable()->after('check_out_qc');
            $table->dateTime('check_out_sewing')->nullable()->after('check_in_sewing');

            $table->dateTime('check_in_setting')->nullable()->after('check_out_sewing');
            $table->dateTime('check_out_setting')->nullable()->after('check_in_setting');

            $table->dateTime('check_in_lipatan')->nullable()->after('check_out_setting');
            $table->dateTime('check_out_lipatan')->nullable()->after('check_in_lipatan');

            $table->dateTime('check_in_packing')->nullable()->after('check_out_lipatan');
            $table->dateTime('check_out_packing')->nullable()->after('check_in_packing');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('m_plan_machine', function (Blueprint $table) {
            $table->dropColumn([
                'check_in_knitting', 'check_out_knitting',
                'check_in_qc', 'check_out_qc',
                'check_in_sewing', 'check_out_sewing',
                'check_in_setting', 'check_out_setting',
                'check_in_lipatan', 'check_out_lipatan',
                'check_in_packing', 'check_out_packing',
            ]);
        });
    }
};
