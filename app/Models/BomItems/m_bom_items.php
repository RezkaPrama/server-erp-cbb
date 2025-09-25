<?php

namespace App\Models\BomItems;

use App\Models\BomHeaders\m_bom_headers;
use App\Models\ProductionPlans\t_production_plans;
use App\Models\Produk\m_product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_bom_items extends Model
{
    use HasFactory;
    protected $table = 'm_bom_items';
    public $timestamps = false;

    protected $fillable = ['bom_id','name','supplier_name','color','size','type','uom','quantity','price_per_unit','total_price'];
   
    public function product()
    {
        return $this->belongsTo(m_product::class, 'bom_id', 'id_product');
    }

   
}
