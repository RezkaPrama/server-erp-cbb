<?php

namespace App\Models\Crm;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrmSendReturn extends Model
{
    use HasFactory;

    protected $table = 't_crm_send_return';
    
    protected $fillable = [
        'no_retur',
        'tgl_terima',
        'periode',
        'idemployee',
        'id_cust',
        'j_transaksi',
        'j_barang',
        'id_warehouse_from',
        'type',
        'status',
        'bruto_amount',
        'discount_percentage',
        'discount_percentage_2',
        'discount_percentage_3',
        'discount_amount',
        'discount_amount_2',
        'discount_amount_3',
        'total_discount_amount',
        'netto_amount',
        'hpp_amount',
        'total_pack',
        'total_pasang',
        'total_retur_terima',
        'id_jenis_barang',
        'status_faktur',
        'status_payment',
        'note',
        'no_faktur',
        'update_date',
        'create_by',
        'update_by'
    ];

    /**
     * Get details of the return
     */
    public function details()
    {
        return $this->hasMany(CrmSendReturnDetail::class, 'inv_send_return_id', 'id');
    }
}
