<?php

namespace Modules\WorkOrders\Entities;

use App\Models\MPlanMachine\m_plan_machine;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PlanManufakture\Entities\PlanMachineAssignment;
use Modules\PlanManufakture\Entities\PlanManufakture;

class WorkOrder extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_work_orders';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'parent_id',
        'production_plan_id',
        'work_order_code',
        'qr_code',
        'total_qty_plan',
        'actual_qty_knitting',
        'actual_qty_knitting_dz',
        'actual_qty_knitting_pcs',
        'actual_qty_qc',
        'actual_qty_sewing',
        'actual_qty_setting',
        'actual_qty_lipatan',
        'actual_qty_packing',
        'status',
        'id_proses',
        'start_date',
        'end_date',
        'notes',
        'bs_a_qty',
        'bs_b_qty',
        'bs_c_qty',
        'majun_gram',
        'bs_a_qty_qc',
        'bs_b_qty_qc',
        'bs_c_qty_qc',
        'majun_gram_qc',
        'qc_pic',
        'sewing_pic',
        'setting_pic',
        'lipatan_pic',
        'packing_pic',
        'is_partial_processing',
        'total_transferred_qty',
        'stage_progress',
    ];

    public function workOrderDetails()
    {
        return $this->hasMany(WorkOrderDetail::class, 'work_order_id');
    }

    public function machineAssignments()
    {
        return $this->hasMany(PlanMachineAssignment::class, 'plan_id');
    }

    public function productionPlan()
    {
        return $this->belongsTo(PlanManufakture::class, 'production_plan_id', 'id');
    }

    // public function machineAssignments()
    // {
    //     return $this->hasManyThrough(
    //         PlanMachineAssignment::class,
    //         PlanManufakture::class,
    //         'id',
    //         'plan_id',
    //         'production_plan_id',
    //         'id'
    //     );
    // }

    // Tambahkan relasi parent-child
    public function parent()
    {
        return $this->belongsTo(WorkOrder::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(WorkOrder::class, 'parent_id');
    }

    public function knittingProgress()
    {
        return $this->hasOne(WorkOrderKnittingProgress::class);
    }

    // Di Model WorkOrder
    // public function processHistories()
    // {
    //     return $this->hasMany(WorkOrderProcessHistory::class, 'work_order_id');
    // }

    // public function getProcessHistory($process)
    // {
    //     return $this->processHistories()
    //                 ->where('process', $process)
    //                 ->with(['machineAssignments.mesin'])
    //                 ->orderBy('processed_at', 'desc')
    //                 ->get();
    // }

    // public function dyeingOutputs()
    // {
    //     return $this->hasMany(WorkOrderDyeingOutput::class);
    // }
}
