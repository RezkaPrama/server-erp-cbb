<?php

namespace App\Models\MPlanMachine;

use App\Models\Mesin\m_mc;
use App\Models\WorkOrders\t_work_orders;
use App\Models\ManufactureProductionPlans\t_manufacture_production_plans;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_plan_machine extends Model
{
    use HasFactory;
    protected $table = 'm_plan_machine';
    protected $fillable = [
        'tanggal_knitting',
        'tanggal_qc',
        'tanggal_sewing',
        'tanggal_setting',
        'tanggal_lipatan',
        'tanggal_packing',
        'check_in_knitting',
        'check_out_knitting',
        'check_in_qc',
        'check_out_qc',
        'check_in_sewing',
        'check_out_sewing',
        'check_in_setting',
        'check_out_setting',
        'check_in_lipatan',
        'check_out_lipatan',
        'check_in_packing',
        'check_out_packing',
        'production_plan_id', 
        'work_order_code', 
        'work_order_id', 
        
        
        'plan_id',
        'machine_id',
        'pic',
        'pic_qc',
        'pic_sewing',
        'pic_setting',
        'pic_lipatan',
        'pic_packing',
        'pic_order',
        'warna',
        'ukuran',
        'actual_qty_knitting',
        'actual_qty_qc',
        'actual_qty_sewing',
        'actual_qty_setting',
        'actual_qty_lipatan',
        'actual_qty_packing',
        'bs_a_qty',
        'bs_a_qty_qc',
        'bs_a_qty_sewing',
        'bs_a_qty_setting',
        'bs_a_qty_lipatan',
        'bs_a_qty_packing',
        'bs_b_qty',
        'bs_b_qty_qc',
        'bs_b_qty_sewing',
        'bs_b_qty_setting',
        'bs_b_qty_lipatan',
        'bs_b_qty_packing',
        'bs_c_qty',
        'bs_c_qty_qc',
        'bs_c_qty_sewing',
        'bs_c_qty_setting',
        'bs_c_qty_lipatan',
        'bs_c_qty_packing',
        'majun_gram',
        'majun_gram_qc',
        'majun_gram_sewing',
        'majun_gram_setting',
        'majun_gram_lipatan',
        'majun_gram_packing',
        'notes',
        'tanggal_knitting',
        'tanggal_qc',
        'tanggal_sewing',
        'tanggal_setting',
        'tanggal_lipatan',
        'tanggal_packing'
    ];

    public function workOrder()
    {
        return $this->belongsTo(t_work_orders::class, 'plan_id', 'production_plan_id');
    }

    public function machine()
    {
        return $this->belongsTo(m_mc::class, 'machine_id', 'id');
    }

    public function manufacturePlan()
    {
        return $this->belongsTo(\App\Models\ManufactureProductionPlans\t_manufacture_production_plans::class, 'manufacture_plan_id', 'id');
    }

    public function mPlanMachine()
{
    return $this->hasMany(m_plan_machine::class, 'work_order_code', 'work_order_code');
}



}
