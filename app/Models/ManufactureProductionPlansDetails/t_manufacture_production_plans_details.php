<?php

namespace App\Models\ManufactureProductionPlansDetails;

use App\Models\WorkOrders\t_work_orders;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class t_manufacture_production_plans_details extends Model
{
    use HasFactory;
    protected $table = 't_manufacture_production_plans_details';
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


    public function order()
    {
        return $this->belongsTo(t_work_orders::class, 'product_plan_id', 'id');
    }

}
