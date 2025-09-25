<?php

namespace Modules\ReceiptReturnInventory\Entities;

use App\Models\Master\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryReceivingReturn extends Model
{
    use HasFactory;

    protected $table = 't_inventory_receiving_return';

    protected $fillable = [
        'no_retur_penerimaan',
        'tgl_retur_penerimaan',
        'periode',
        'penerima',
        'j_transaksi',
        'j_barang',
        'id_warehouse_to',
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
        'note',
        'noreferensi',
        'update_date',
        'create_by',
        'create_date',
        'updated_at',
        'update_by'
    ];

    public function details()
    {
        return $this->hasMany(InventoryReceivingReturnDetails::class, 'inv_receiving_return_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'id_warehouse_from', 'id_warehouse');
    }
}
