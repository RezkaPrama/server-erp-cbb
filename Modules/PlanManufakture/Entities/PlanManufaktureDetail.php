<?php

namespace Modules\PlanManufakture\Entities;

use App\Models\Master\Mesin;
use App\Models\Master\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PlanManufaktureDetail extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_production_plans_details';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'production_plan_id',
        'id_product',
        'id_mc',
        'product_name',
        'product_barcode',
        'quantity',
        'scheduled_date',
        'notes'
    ];

    protected $guarded = [];

    protected $with = ['product'];

    public function product() {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }

    public function productionPlan()
    {
        return $this->belongsTo(PlanManufakture::class, 'production_plan_id', 'id');
    }

    public function mesin()
    {
        return $this->belongsTo(Mesin::class, 'id_mc');
    }
}
