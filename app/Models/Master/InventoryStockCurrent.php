<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryStockCurrent extends Model
{
    use HasFactory;

    protected $table = 't_inventory_stock_current';
    protected $primaryKey = 'id_stock';
    public $timestamps = false;

    protected $fillable = [
        'id_warehouse',
        'id_product',
        'current_quantity_pack',
        'current_quantity_pcs',
        'last_updated',
        'bs_a_qty',
        'bs_b_qty',
        'bs_c_qty',
        'majun_gram',
        'status',
        'saldo_awal_dz',
        'saldo_awal_psg',
        'masuk_dz',
        'masuk_psg',
        'proses_bagus_dz',
        'proses_bagus_psg',
        'proses_sp_dz',
        'proses_sp_psg',
        'saldo_akhir_dz',
        'saldo_akhir_psg',
        'bs_dz',
        'bs_psg',
        'sisa_bagus_dz',
        'sisa_bagus_psg',
        'wip_status',
        'created_at',
        'updated_at',
    ];

    protected $guarded = [];

    protected $with = ['product'];

    public function product() {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'id_warehouse');
    }

}
