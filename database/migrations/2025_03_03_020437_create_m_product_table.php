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
        Schema::create('m_product', function (Blueprint $table) {
            $table->id('id_product');
            $table->string('image');
            $table->string('name');
            $table->integer('id_brand');
            $table->enum('type',['Layanan','Barang persediaan','Barang Habis Pakai','Hantag','Sticker','Band','Hanger','Benang','Plastik','Struk','Spandek','Karet']);
            $table->integer('id_category');
            $table->text('description');
            $table->string('barcode');
            $table->decimal('cogs');
            $table->decimal('price_buy');
            $table->decimal('price_buy_unit');
            $table->decimal('price_sell');
            $table->decimal('margin');
            $table->integer('discount');
            $table->integer('set_buy');
            $table->integer('set_sell');
            $table->enum('status',['Active','Non Active','Inactive']);
            $table->decimal('weight');
            $table->integer('id_uom');
            $table->decimal('volume');
            $table->integer('account_inventory');
            $table->integer('account_sale');
            $table->integer('account_cogs');
            $table->integer('account_expense');
            $table->string('akronim');
            $table->string('art');
            $table->integer('id_color');
            $table->integer('id_size');
            $table->string('supplier_name');
            $table->string('color');
            $table->string('size');
            $table->integer('quantity');
            $table->decimal('price_per_unit');
            $table->decimal('total_price');
            $table->tinyInteger('normal');
            $table->tinyInteger('counter');
            $table->tinyInteger('netto');
            $table->tinyInteger('khusus');
            $table->tinyInteger('obral');
            $table->integer('laba');
            $table->string('kategori');
            $table->enum('group_trans',['Normal','Counter','Netto','Khusus','Obral']);
            $table->char('id_jenis_barang');
            $table->char('idmerk');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_product');
    }
};
