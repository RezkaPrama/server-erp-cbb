<?php

namespace App\Models\WorkOrders;

use App\Models\BomSPK\m_bom_spk;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use App\Models\MPlanMachine\m_plan_machine;
use App\Models\WorkOrderDetails\t_work_order_details;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\ManufactureProductionPlans\t_manufacture_production_plans;
use App\Models\ManufactureProductionPlansDetails\t_manufacture_production_plans_details;
use App\Models\Perencanaan\m_perencanaan;
use App\Models\WorkOrderKnitting\m_work_order_knitting;

class t_work_orders extends Model
{
    use HasFactory;
    protected $table = 't_work_orders';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $appends = ['sisa_perencanaan'];
    protected $fillable = [
        'production_plan_id',
        'work_order_code',
        'qr_code',
        'total_qty_plan',

        'actual_qty_knitting',
        'actual_qty_qc',
        'actual_qty_sewing',
        'actual_qty_setting',
        'actual_qty_lipatan',
        'actual_qty_packing',

        'total_bs_a_qty', 
        'total_bs_a_qty_qc', 
        'total_bs_a_qty_sewing', 
        'total_bs_a_qty_setting', 
        'total_bs_a_qty_lipatan', 
        'total_bs_a_qty_packing', 

        'total_actual_qty', 
        'total_actual_qty_qc', 
        'total_actual_qty_sewing', 
        'total_actual_qty_setting', 
        'total_actual_qty_lipatan', 
        'total_actual_qty_packing', 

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

        'bs_a_qty',
        'bs_b_qty',
        'bs_c_qty',
        'majun_gram',
        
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
        
        'status',
        'id_proses',
        'start_date',
        'end_date',
        'note',
    ];

    public function manufacturePlan()
    {
        return $this->belongsTo(t_manufacture_production_plans::class, 'production_plan_id', 'id');
    }

    // public function planMachines()
    // {
    //     return $this->hasMany(m_plan_machine::class, 'plan_id', 'production_plan_id');
    // }

        // TWorkOrder.php
    public function planMachines() {
        return $this->hasMany(m_plan_machine::class,'work_order_id');
    }

        public function knitting()
    {
        return $this->hasOne(m_work_order_knitting::class, 'work_order_id', 'work_order_id');
    }


    public function mPlanMachine()
    {
        return $this->hasMany(m_plan_machine::class, 'work_order_id', 'id');
    }
    
    public function mPlan()
    {
        return $this->belongsTo(t_manufacture_production_plans::class, 'm_plan_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(t_work_order_details::class, 'work_order_id', 'id');
    }

    public function productName()
    {
        return $this->hasMany(t_manufacture_production_plans_details::class, 'product_plan_id', 'id');
    }

    public function bom()
    {
        return $this->hasOne(m_bom_spk::class, 'work_order_code', 'work_order_code');
    }

    public function getSisaPerencanaanAttribute()
    {
        $totalQtyPlan = floatval($this->total_qty_plan ?? 0);
        $totalActualQty = floatval($this->total_actual_qty ?? 0);
        return $totalQtyPlan - $totalActualQty;
    }

    public function getSisaQtyAttribute()
    {
        return $this->total_qty_plan - ($this->perencanaan->total_actual_qty_knitting ?? 0);
    }

    public function perencanaan()
    {
        return $this->hasOne(m_perencanaan::class, 'work_order_id', 'id'); // Pastikan kolom relasi benar
    }

    public function planMachine()
    {
        return $this->belongsTo(m_plan_machine::class, 'plan_id','id');
    }

    public function workOrderDetail()
    {
        return $this->hasMany(t_work_order_details::class, 'work_order_id', 'id');
    }

    public function bomSpk()
    {
        return $this->hasOneThrough(
            m_bom_spk::class,
            t_work_order_details::class,
            'work_order_id',   // Foreign key di t_work_order_details
            'product_plan_id', // Foreign key di m_bom_spk
            'id',              // Primary key di t_work_orders
            'product_plan_id'  // Primary key di t_work_order_details
        );
    }

    public function workOrders()
    {
        return $this->hasMany(t_work_orders::class, 'work_order_code', 'work_order_code');
    }
    
}
