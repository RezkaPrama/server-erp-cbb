<?php

namespace Modules\PlanManufakture\Entities;

use App\Models\Master\Mesin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\WorkOrders\Entities\WorkOrder;

class PlanManufakture extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_production_plans';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'parent_id',
        'date',
        'code',
        'id_sales_order',
        'id_contact',
        'total_qty',
        'total_hpp',
        'planned_date',
        'status',
        'type',
        'warehouse',
        'note',
        'status_note',
        'approved_by',
        'created_at',
        'updated_at',
        'updated_by',
        'approved_at',
        'rejected_by',
        'rejected_at'
    ];

    public function details()
    {
        return $this->hasMany(PlanManufaktureDetail::class, 'production_plan_id', 'id');
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class, 'production_plan_id');
    }

    public function machineAssignments()
    {
        return $this->hasMany(PlanMachineAssignment::class, 'plan_id');
    }

    public function firstDetail()
    {
        return $this->hasOne(PlanManufaktureDetail::class, 'production_plan_id', 'id')
            ->with('machine.mesinLine')
            ->orderBy('id', 'asc');
    }
}
