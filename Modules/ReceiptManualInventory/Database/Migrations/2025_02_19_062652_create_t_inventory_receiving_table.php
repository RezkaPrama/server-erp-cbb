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
        Schema::create('t_inventory_receiving', function (Blueprint $table) {
            $table->id();
            $table->string('no_penerimaan', 17);
            $table->date('tgl_terima')->nullable();
            $table->char('periode', 4)->nullable();
            $table->char('id_supplier', 11)->nullable();
            $table->char('id_penerima', 11)->nullable();
            $table->char('id_penyerah', 11)->nullable();
            $table->integer('id_warehouse_from')->nullable();
            $table->integer('id_warehouse_to')->nullable();
            $table->enum('type', ['kirim', 'terima'])->nullable();
            $table->enum('status', ['pending', 'processing', 'shipped', 'completed', 'canceled'])->default('pending');
            $table->integer('bruto')->nullable();
            $table->integer('diskon1')->nullable();
            $table->integer('diskon2')->nullable();
            $table->integer('netto')->nullable();
            $table->integer('hpp')->nullable();
            $table->integer('total_pack')->nullable();
            $table->integer('total_pasang')->nullable();
            $table->integer('total_terima')->nullable();
            $table->char('id_jenis_barang', 5)->nullable();
            $table->string('status_faktur', 10)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('t_inventory_receiving');
    }
};
