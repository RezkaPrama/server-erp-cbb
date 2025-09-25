<?php

namespace Modules\SendReturnInventory\Entities;

use App\Models\Master\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventorySendReturnDetail extends Model
{
    use HasFactory;

    protected $table = 't_inventory_send_return_detail';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'inv_send_return_id', 'no_retur', 'id_product', 'barcode', 'product_name',
        'qty', 'quantity_pack', 'quantity_pack_db', 'price_pack', 'quantity_pcs',
        'price_pcs', 'sub_total', 'subtotal_ps_detail', 'hpp'
    ];

    protected $guarded = [];

    protected $with = ['product'];

    public function product() {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }

    public function inventorySendReturn()
    {
        return $this->belongsTo(InventorySendReturn::class, 'inv_send_return_id', 'id');
    }
}
