<?php

namespace Modules\StockOpname\Entities;

use App\Models\Master\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockOpnameDetail extends Model
{
    use HasFactory;

    protected $table = 't_inventory_stock_opname_detail';
    protected $primaryKey = 'id_opname_detail';
    public $timestamps = false;

    protected $fillable = [
        'id_opname',
        'id_product',
        'product_name',
        'barcode',
        'system_quantity',
        'physical_pack',
        'physical_pcs',
        'physical_all_pcs',
        'difference_quantity',
        'notes',
        'bs_a_qty',
        'bs_b_qty',
        'bs_c_qty',
        'majun_gram',
        'cones_quantity'
    ];

    public function opname()
    {
        return $this->belongsTo(StockOpname::class, 'id_opname', 'id_opname');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }
}
