<?php

namespace App\Models\ProductionPlansDetails;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class t_production_plans_details extends Model
{
    use HasFactory;
    protected $table = 't_production_plans_details';
    protected $fillable = [
        'production_plan_id',
        'id_product',
        'product_name',
        'product_barcode',
        'quantity',
        'notes'
    ];
}
