<?php

namespace App\Models\BomSPK;

use App\Models\WorkOrderDetails\t_work_order_details;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_bom_spk extends Model
{
    use HasFactory;
    protected $table = 'm_bom_spk';
    protected $fillable = [
        'product_id',
        'benang',
        'spandex_1',
        'supplier_spandex_1',
        'qty_spandex_1',
        'spandex_2',
        'supplier_spandex_2',
        'qty_spandex_2',
        'karet',
        'qty_karet',
        'nylon_1',
        'qty_nylon_1',
        'pe_1',
        'qty_pe_1',
        'pe_2',
        'qty_pe_2',
        'pe_3',
        'qty_pe_3',
        'nylon_skc_1',
        'qty_nylon_skc_1',
        'nylon_skc_2',
        'qty_nylon_skc_2',
        'nylon_skc_3',
        'qty_nylon_skc_3',
        'nylon_skc_4',
        'qty_nylon_skc_4',
        'karet_1_panjang_HT_168',
        'karet_1_putaran_HT_168',
        'karet_1_lebar_HT_168',
        'karet_1_tarikan_HT_168',
        'karet_2_panjang_HT_168',
        'karet_2_putaran_HT_168',
        'karet_2_lebar_HT_168',
        'karet_2_tarikan_HT_168',
        'body_1_panjang_HT_168',
        'body_1_putaran_HT_168',
        'body_1_lebar_HT_168',
        'body_1_tarikan_HT_168',
        'body_2_panjang_HT_168',
        'body_2_putaran_HT_168',
        'body_2_lebar_HT_168',
        'body_2_tarikan_HT_168',
        'karet_1_panjang_DK_168',
        'karet_1_putaran_DK_168',
        'karet_1_lebar_DK_168',
        'karet_1_tarikan_DK_168',
        'karet_2_panjang_DK_168',
        'karet_2_putaran_DK_168',
        'karet_2_lebar_DK_168',
        'karet_2_tarikan_DK_168',
        'body_1_panjang_DK_168',
        'body_1_putaran_DK_168',
        'body_1_lebar_DK_168',
        'body_1_tarikan_DK_168',
        'body_2_panjang_DK_168',
        'body_2_putaran_DK_168',
        'body_2_lebar_DK_168',
        'body_2_tarikan_DK_168',  
    ];

    public function workOrderDetails()
    {
        return $this->hasMany(t_work_order_details::class, 'product_id', 'product_id');
    }
}
