<?php

namespace App\Models\WorkOrderDetails;

use App\Models\BomSPK\m_bom_spk;
use App\Models\WorkOrders\t_work_orders;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class t_work_order_details extends Model
{
    use HasFactory;
    protected $table = 't_work_order_details';
    protected $fillable = [
        'work_order_id',
        'product_name',
        'id_product',
        'product_barcode',
        'qty_plan',
        'qty_knitting',
        'qty_qc',
        'qty_sewing',
        'qty_setting',
        'qty_lipatan',
        'qty_packing',
        'scheduled_date',
        'status',
        'notes',
        'shift',
        'bs_a_qty',
        'bs_b_qty',
        'bs_c_qty',
        'majun_gram',
        'bs_a_qty_qc',
        'bs_b_qty_qc',
        'bs_c_qty_qc',
        'maju_gram_qc',
        'transferred_qty',
    ];

    // public function bomSpk()
    // {
    //     return $this->hasOne(m_bom_spk::class, 'product_plan_id', 'product_plan_id');
    // }

    public function workOrder()
    {
        return $this->belongsTo(t_work_orders::class, 'work_order_id', 'id');
    }

    public function bomSpk()
    {
        return $this->belongsTo(m_bom_spk::class, 'product_id', 'product_id');
    }

    
}
