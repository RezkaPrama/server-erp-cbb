<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Purchase\Entities\PurchaseDetail;

class Product extends Model
{
    use HasFactory;

    // Tentukan nama tabel yang sesuai
    protected $table = 'm_product';

    // Tentukan primary key
    protected $primaryKey = 'id';

    // Jika primary key bukan auto-increment
    public $incrementing = false;

    // Jika primary key menggunakan tipe string
    protected $keyType = 'string';

    // Menonaktifkan fitur timestamps jika tidak digunakan
    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
        'barcode',
        'cogs',
        'price_buy',
        'price_sell',
        'set_buy',
        'set_sell',
        'set_sell',
        'status',
        'id_uom',
        'stock',
        'stock_alert',
        'supplier_id',
        'created_at',
        'updated_at',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class, 'purchase_id');
    }

    public function incrementStock($receivedQty)
    {
        $this->increment('stock', $receivedQty);
    }
}
