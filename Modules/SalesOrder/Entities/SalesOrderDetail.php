<?php

namespace Modules\SalesOrder\Entities;

use App\Models\Master\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesOrderDetail extends Model
{
    use HasFactory;

    protected $table = 't_crm_sales_order_detail';
    protected $primaryKey = 'id';
    public $timestamps = true;
    public $incrementing = true;

    protected $fillable = [
        'sales_order_id', 'id_product', 'product_name', 'barcode', 'quantity_pack', 'qty', 'price_pack',
        'quantity_pcs', 'price_pcs', 'sub_total', 'subtotal_ps_detail', 'product_discount_amount', 'hpp',
        'product_tax_amount', 'note', 'created_at', 'updated_at'
    ];

    protected $guarded = [];

    protected $with = ['product'];

    public function product() {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }
}
