<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_yarn_min_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('color', 100);
            $table->decimal('min_stock', 10, 2)->default(0.00);
            $table->boolean('is_active')->default(true);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
            
            $table->index(['name', 'is_active']);
        });

        // Insert default data
        // DB::table('m_yarn_min_stocks')->insert([
        //     [
        //         'name' => "PE 20'S",
        //         'color' => 'HITAM',
        //         'min_stock' => 500.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => "PE 20'S",
        //         'color' => 'M71',
        //         'min_stock' => 100.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => "PE 20'S",
        //         'color' => 'M81',
        //         'min_stock' => 200.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => "PE 20'S",
        //         'color' => 'PUTIH',
        //         'min_stock' => 300.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => "NYLON 70/2",
        //         'color' => 'PUTIH',
        //         'min_stock' => 300.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => 'SPANDEX',
        //         'color' => 'SPANDEX HITAM (CHARMOR NILON)',
        //         'min_stock' => 50.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => 'SPANDEX',
        //         'color' => 'SPANDEX PUTIH (CHARMOR NILON)',
        //         'min_stock' => 50.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => 'SPANDEX',
        //         'color' => 'SPANDEX HITAM ROTTO',
        //         'min_stock' => 50.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => 'SPANDEX',
        //         'color' => 'SPANDEX PUTIH ROTTO',
        //         'min_stock' => 50.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => 'SPANDEX',
        //         'color' => 'SPANDEX HITAM (CHARMOR)',
        //         'min_stock' => 200.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => 'SPANDEX',
        //         'color' => 'SPANDEX PUTIH(CHARMOR)',
        //         'min_stock' => 300.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => 'KARET',
        //         'color' => 'KARET HITAM',
        //         'min_stock' => 100.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ],
        //     [
        //         'name' => 'KARET',
        //         'color' => 'KARET PUTIH',
        //         'min_stock' => 100.00,
        //         'is_active' => true,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ]
        // ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('m_yarn_min_stocks');
    }
};
