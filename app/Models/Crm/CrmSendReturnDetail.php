<?php

namespace App\Models\Crm;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrmSendReturnDetail extends Model
{
    use HasFactory;

    protected $table = 't_crm_send_return_detail';
    
    public $timestamps = false;
    
    protected $fillable = [
        'inv_send_return_id',
        'no_retur',
        'id_product',
        'barcode',
        'product_name',
        'qty',
        'quantity_pack',
        'price_pack',
        'quantity_pcs',
        'price_pcs',
        'sub_total',
        'subtotal_ps_detail',
        'hpp'
    ];

    /**
     * Get the return header
     */
    public function header()
    {
        return $this->belongsTo(CrmSendReturn::class, 'inv_send_return_id', 'id');
    }
}
