<?php

namespace Modules\ReceiptManualInventory\Entities;

use App\Models\Master\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryReceiving extends Model
{
    use HasFactory;

    protected $table = 't_inventory_receiving';
    public $timestamps = false;

    protected $fillable = [
        'no_penerimaan',
        'tgl_terima',
        'periode',
        'penyerah',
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
        'total_terima',
        'id_jenis_barang',
        'status_faktur',
        'status_payment',
        'note',
        'no_pengiriman',
        'update_date',
        'create_by',
        'created_at',
        'update_by',
        'updated_at'
    ];

    public function details()
    {
        return $this->hasMany(InventoryReceivingDetails::class, 'inv_receiving_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'id_warehouse_from', 'id_warehouse');
    }
}
