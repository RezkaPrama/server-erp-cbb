<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryRawMaterialsStockCurrent extends Model
{
    use HasFactory;

    protected $table = 't_inventory_raw_materials_stock_current';
    protected $primaryKey = 'id_stock';
    public $timestamps = false;

    protected $fillable = [
        'id_warehouse',
        'id_product',
        'barcode',
        'product_name',
        'id_uom',
        'qty',
        'last_updated',
        'bs_a_qty',
        'bs_b_qty',
        'bs_c_qty',
        'majun_gram',
        'status',
        'cones_quantity'
    ];

    protected $guarded = [];

    protected $with = ['product'];

    public function product() {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }
}
