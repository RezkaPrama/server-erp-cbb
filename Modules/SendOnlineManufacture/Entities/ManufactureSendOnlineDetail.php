<?php

namespace Modules\SendOnlineManufacture\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ManufactureSendOnlineDetail extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_send_online_detail';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'inv_send_id', 'no_faktur', 'id_product', 'barcode', 'product_name',
        'qty', 'quantity_pack', 'price_pack', 'quantity_pcs', 'price_pcs',
        'sub_total', 'subtotal_ps_detail', 'hpp', 'note'
    ];

    /**
     * Relasi ke tabel utama (t_manufacture_send_online)
     */
    public function manufactureSendOnline()
    {
        return $this->belongsTo(ManufactureSendOnline::class, 'inv_send_id', 'id');
    }
}
