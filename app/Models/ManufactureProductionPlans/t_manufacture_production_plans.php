<?php

namespace App\Models\ManufactureProductionPlans;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\WorkOrders\t_work_orders;
use Illuminate\Database\Eloquent\Model;

class t_manufacture_production_plans extends Model
{
    use HasFactory;
    protected $table = 't_manufacture_production_plans';
    protected $primaryKey = 'id';
    protected $fillable = [
        'date',
        'code',
        'id_sales_order',
        'id_contact',
        'total_qty',
        'total_hpp',
        'planned_date',
        'status',
        'type',
        'note',
        'status_note',
        'approved_by',
        'updated_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
    ];

    public function workOrders()
    {
        return $this->hasMany(t_work_orders::class, 'production_plan_id', 'id');
    }

}
