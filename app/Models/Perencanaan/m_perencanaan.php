<?php

namespace App\Models\Perencanaan;

use App\Models\WorkOrders\t_work_orders;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_perencanaan extends Model
{
    use HasFactory;
    protected $table = 't_perencanaan';
    // protected $fillable = [
    //    'production_plan_id',
    //    'tanggal_perencanaan',
    //     'work_order_code',
    //     'status',
    //     'actual_qty_knitting',
    //     'total_actual_qty_knitting',
    //     'actual_qty_qc',
    //     'total_actual_qty_qc',
    //     'actual_qty_sewing',
    //     'total_actual_qty_sewing',
    //     'actual_qty_setting',
    //     'total_actual_qty_setting',
    //     'actual_qty_lipatan',
    //     'total_actual_qty_lipatan',
    //     'actual_qty_packing',
    //     'total_actual_qty_packing',
    // ];

    protected $fillable = [
        'plan_id',
        'work_order_id',
        'machine_id',
        'pic',
        'pic_qc',
        'pic_sewing',
        'tanggal_knitting',
        'tanggal_qc',
        'tanggal_sewing',
        'tanggal_setting',
        'tanggal_lipatan',
        'tanggal_packing',
        'pic_setting',
        'pic_lipatan',
        'pic_packing',
        'pic_order',
        'actual_qty_knitting',
        'actual_qty_qc',
        'actual_qty_sewing',
        'actual_qty_setting',
        'actual_qty_lipatan',
        'actual_qty_packing',
        'notes',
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
        'warna',
        'ukuran',
        'target',
    ];

    protected $casts = [
        'tanggal_knitting' => 'date',
        'tanggal_qc' => 'date',
        'tanggal_sewing' => 'date',
        'tanggal_setting' => 'date',
        'tanggal_lipatan' => 'date',
        'tanggal_packing' => 'date',
        'actual_qty_knitting' => 'float',
        'actual_qty_qc' => 'float',
        'actual_qty_sewing' => 'float',
        'actual_qty_setting' => 'float',
        'actual_qty_lipatan' => 'float',
        'actual_qty_packing' => 'float',
        'bs_a_qty' => 'float',
        'bs_b_qty' => 'float',
        'bs_c_qty' => 'float',
        'majun_gram' => 'float',
        'bs_a_qty_qc' => 'float',
        'bs_b_qty_qc' => 'float',
        'bs_c_qty_qc' => 'float',
        'majun_gram_qc' => 'float',
        'bs_a_qty_sewing' => 'float',
        'bs_b_qty_sewing' => 'float',
        'bs_c_qty_sewing' => 'float',
        'majun_gram_sewing' => 'float',
        'bs_a_qty_setting' => 'float',
        'bs_b_qty_setting' => 'float',
        'bs_c_qty_setting' => 'float',
        'majun_gram_setting' => 'float',
        'bs_a_qty_lipatan' => 'float',
        'bs_b_qty_lipatan' => 'float',
        'bs_c_qty_lipatan' => 'float',
        'majun_gram_lipatan' => 'float',
        'bs_a_qty_packing' => 'float',
        'bs_b_qty_packing' => 'float',
        'bs_c_qty_packing' => 'float',
        'majun_gram_packing' => 'float',
        'target' => 'float',
    ];

    public function workOrder()
    {
        return $this->belongsTo(t_work_orders::class, 'work_order_id', 'id'); // Pastikan kolom relasi benar
    }
}
