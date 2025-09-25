<?php

namespace App\Models\WorkOrderSewing;

use App\Models\ManufactureProductionPlans\t_manufacture_production_plans;
use App\Models\MPlanMachine\m_plan_machine;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class m_work_order_sewing extends Model
{
    use HasFactory;
    protected $table = 't_work_orders';
    protected $fillable = [
      'production_plan_id',
        'work_order_code',
        'order_id',
        'total_actual_qty', 
        'total_actual_qty_qc', 
        'total_actual_qty_sewing', 
        'total_actual_qty_setting', 
        'total_actual_qty_lipatan', 
        'total_actual_qty_packing', 
        'total_bs_a_qty', 
        'total_bs_a_qty_qc', 
        'total_bs_a_qty_sewing', 
        'total_bs_a_qty_setting', 
        'total_bs_a_qty_lipatan', 
        'total_bs_a_qty_packing', 
        'total_bs_b_qty', 
        'total_bs_b_qty_qc', 
        'total_bs_b_qty_sewing', 
        'total_bs_b_qty_setting', 
        'total_bs_b_qty_lipatan', 
        'total_bs_b_qty_packing', 
        'total_bs_c_qty', 
        'total_bs_c_qty_qc', 
        'total_bs_c_qty_sewing', 
        'total_bs_c_qty_setting', 
        'total_bs_c_qty_lipatan', 
        'total_bs_c_qty_packing', 
        'total_majun_gram',
        'total_majun_gram_qc',
        'total_majun_gram_sewing',
        'total_majun_gram_setting',
        'total_majun_gram_lipatan',
        'total_majun_gram_packing',
        'qr_code',
        'total_qty_plan',
        'actual_qty_knitting',
        'actual_qty_qc',
        'actual_qty_sewing',
        'actual_qty_setting',
        'actual_qty_lipatan',
        'actual_qty_packing',
        'status',
        'id_proses',
        'start_date',
        'end_date',
        'note',
    ];

     // Relasi ke Plan Machines
     public function planMachines()
     {
        return $this->hasMany(m_plan_machine::class, 'wo_id', 'id');
    }
     
     public function manufacturePlan()
     {
         return $this->belongsTo(t_manufacture_production_plans::class, 'manufacture_plan_id', 'id');
     }

     
}
