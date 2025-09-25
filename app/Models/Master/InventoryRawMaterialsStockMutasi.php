<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryRawMaterialsStockMutasi extends Model
{
    use HasFactory;

    protected $table = 't_inventory_raw_materials_stock_mutasi';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id_product',
        'barcode',
        'product_name',
        'qty_before',
        'qty',
        'in1',
        'out1',
        'saldo',
        'cones_quantity',
        'trans_type',
        'trans_no',
        'created_by',
        'create_date',
        'created_at'
    ];
}
