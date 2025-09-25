<?php

namespace Modules\ReceiptReturnInventory\Entities;

use App\Models\Master\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryReceivingReturnDetails extends Model
{
    use HasFactory;

    protected $table = 't_inventory_receiving_return_detail';

    protected $fillable = [
        'inv_receiving_return_id',
        'no_retur_penerimaan',
        'id_product',
        'barcode',
        'product_name',
        'qty',
        'quantity_pack',
        'price_pack',
        'quantity_pcs',
        'price_pcs',
        'sub_total',
        'subtotal_ps_detail',
        'hpp'
    ];

    protected $guarded = [];

    protected $with = ['product'];

    public function product() {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }

    public function inventoryReceivingReturn()
    {
        return $this->belongsTo(InventoryReceivingReturn::class, 'inv_receiving_return_id');
    }

}
