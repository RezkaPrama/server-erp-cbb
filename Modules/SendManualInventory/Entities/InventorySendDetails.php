<?php

namespace Modules\SendManualInventory\Entities;

use App\Models\Master\Employee;
use App\Models\Master\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventorySendDetails extends Model
{
    use HasFactory;

    protected $table = 't_inventory_send_detail';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'inv_send_id', 'no_faktur', 'id_product', 'barcode', 'product_name',
        'qty', 'quantity_pack', 'price_pack', 'quantity_pcs', 'price_pcs',
        'sub_total', 'subtotal_ps_detail', 'hpp', 'note'
    ];

    protected $guarded = [];

    protected $with = ['product'];

    public function product() {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }

    public function inventorySend()
    {
        return $this->belongsTo(InventorySend::class, 'inv_send_id', 'id');
    }

    
}
