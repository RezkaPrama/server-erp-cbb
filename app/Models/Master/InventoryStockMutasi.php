<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryStockMutasi extends Model
{
    use HasFactory;

    protected $table = 't_inventory_stock_mutasi';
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
        'trans_type',
        'trans_no',
        'create_by',
        'create_date',
        'create_at',
    ];

}
