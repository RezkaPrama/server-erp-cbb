<?php

namespace Modules\ReceiptOnlineManufacture\Entities;

use App\Models\Master\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ManufactureReceivingOnlineDetail extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_receiving_online_detail';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'inv_receiving_id', 'no_penerimaan', 'id_product', 'barcode', 'product_name',
        'qty', 'quantity_pack', 'price_pack', 'quantity_pcs', 'price_pcs', 'sub_total',
        'subtotal_ps_detail', 'hpp'
    ];

    protected $guarded = [];

    protected $with = ['product'];

    public function product() {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }

    public function manufactureReceiving()
    {
        return $this->belongsTo(ManufactureReceivingOnline::class, 'inv_receiving_id');
    }
}
