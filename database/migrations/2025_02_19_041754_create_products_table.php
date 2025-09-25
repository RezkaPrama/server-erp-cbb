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
        Schema::create('m_product', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('name')->nullable();
            $table->integer('id_brand')->nullable();
            $table->enum('type', [
                'Layanan', 'Barang persediaan', 'Barang Habis Pakai', 
                'Hantag', 'Sticker', 'Ban', 'Hanger', 'Benang', 
                'Plastik', 'Struk', 'Spandek', 'Karet', 'Karung', 'Solasi'
            ])->nullable();
            $table->integer('id_category')->nullable();
            $table->text('description')->nullable();
            $table->string('barcode', 64)->nullable();
            $table->decimal('cogs', 10, 0)->nullable();
            $table->decimal('price_buy', 10, 0)->nullable();
            $table->decimal('price_buy_unit', 10, 3)->nullable();
            $table->decimal('price_sell', 10, 0)->nullable();
            $table->decimal('margin', 10, 0)->nullable();
            $table->integer('discount')->default(0)->nullable();
            $table->integer('set_buy')->nullable();
            $table->integer('set_sell')->nullable();
            $table->enum('status', ['Active', 'Non Active', 'Inactive'])->default('Active');
            $table->decimal('weight', 10, 2)->nullable();
            $table->string('id_uom', 11)->nullable();
            $table->decimal('volume', 10, 2)->nullable();
            $table->integer('account_inventory')->nullable();
            $table->integer('account_sale')->nullable();
            $table->integer('account_cogs')->nullable();
            $table->integer('account_expense')->nullable();
            $table->string('akronim', 11)->nullable();
            $table->string('art', 11)->nullable();
            $table->integer('id_color')->nullable();
            $table->integer('id_size')->nullable();
            $table->string('supplier_name', 100)->nullable();
            $table->string('color', 100)->nullable();
            $table->string('size', 100)->nullable();
            $table->integer('quantity')->nullable();
            $table->decimal('price_per_unit', 10, 2)->nullable();
            $table->decimal('total_price', 10, 2)->nullable();
            $table->boolean('normal')->default(false);
            $table->boolean('counter')->default(false);
            $table->boolean('netto')->default(false);
            $table->boolean('khusus')->default(false);
            $table->boolean('obral')->default(false);
            $table->integer('laba')->nullable();
            $table->string('kategori', 11)->nullable();
            $table->enum('group_trans', ['Normal', 'Counter', 'Netto', 'Khusus', 'Obral'])->nullable();
            $table->char('id_jenis_barang', 5)->nullable();
            $table->char('idmerk', 5)->nullable();
            $table->integer('stock')->nullable();
            $table->integer('stock_alert')->nullable();
            $table->bigInteger('supplier_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
