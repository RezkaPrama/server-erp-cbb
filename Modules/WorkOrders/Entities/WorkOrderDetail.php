<?php

namespace Modules\WorkOrders\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkOrderDetail extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_work_order_details';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'work_order_id',
        'product_name',
        'id_product',
        'product_barcode',
        'qty_plan',
        'qty_knitting',
        'qty_knitting_dz',
        'qty_knitting_pcs',
        'qty_qc',
        'qty_sewing',
        'qty_setting',
        'qty_lipatan',
        'qty_packing',
        'scheduled_date',
        'status',
        'notes',
        'color',
        'shift',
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
        'transferred_qty'
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }
}
