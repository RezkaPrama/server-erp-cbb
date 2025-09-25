<?php

namespace Modules\PlanManufakture\Entities;

use App\Models\Master\Mesin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\WorkOrders\Entities\WorkOrder;

class PlanMachineAssignment extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_machine_assignments';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'plan_id', 
        'machine_id', 
        'work_id', 
        'pic', 
        'pic_order', 
        'actual_qty_knitting', 
        'actual_qty_knitting_dz', 
        'actual_qty_knitting_pcs', 
        'warna_input', 
        'ukuran', 
        'actual_qty_qc', 
        'actual_qty_qc_pcs', 
        'actual_qty_sewing', 
        'actual_qty_setting', 
        'actual_qty_lipatan', 
        'actual_qty_packing', 
        'bs_a_qty_knitting', 
        'bs_b_qty_knitting', 
        'bs_c_qty_knitting', 
        'majun_gram_knitting', 
        'bs_a_qty_qc', 
        'bs_b_qty_qc', 
        'bs_c_qty_qc', 
        'majun_gram_qc', 
        'bs_a_qty_sewing', 
        'bs_b_qty_sewing', 
        'bs_c_qty_sewing', 
        'majun_gram_sewing', 
        'bs_a_qty_setting', 
        'bs_b_qty_setting', 
        'bs_c_qty_setting', 
        'majun_gram_setting', 
        'bs_a_qty_lipatan', 
        'bs_b_qty_lipatan', 
        'bs_c_qty_lipatan', 
        'majun_gram_lipatan', 
        'bs_a_qty_packing', 
        'bs_b_qty_packing', 
        'bs_c_qty_packing', 
        'majun_gram_packing', 
        'notes',
        'size_qc', 
        'color_qc', 
        'target_qc', 
        'note_qc',
        'remaining_qty_knitting', 
        'remaining_qty_qc', 
        'last_processed_at',
        'input_date',
        'created_by',
        'is_summary',
        'process_end',
    ];

    public function plan()
    {
        return $this->belongsTo(PlanManufakture::class, 'plan_id');
    }

    public function mesin()
    {
        return $this->belongsTo(Mesin::class, 'machine_id');
    }

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'work_id', 'id');
    }
}
