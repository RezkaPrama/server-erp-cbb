<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\MPS\Entities\MasterProductionSchedule;
use Modules\MPS\Entities\MpsItem;
use Modules\Purchase\Entities\PurchaseDetail;
use Modules\PurchaseReturn\Entities\PurchaseReturnDetails;

class Product extends Model
{
    use HasFactory;

    protected $table = 'm_product';
    
    protected $fillable = [
        'image',
        'name',
        'id_brand',
        'type',
        'id_category',
        'description',
        'barcode',
        'cogs',
        'price_buy',
        'price_buy_unit',
        'price_sell',
        'margin',
        'discount',
        'set_buy',
        'set_sell',
        'status',
        'weight',
        'id_uom',
        'volume',
        'account_inventory',
        'account_sale',
        'account_cogs',
        'account_expense',
        'akronim',
        'art',
        'id_color',
        'id_size',
        'supplier_name',
        'color',
        'size',
        'quantity',
        'price_per_unit',
        'total_price',
        'normal',
        'counter',
        'netto',
        'khusus',
        'obral',
        'laba',
        'kategori',
        'group_trans',
        'id_jenis_barang',
        'idmerk',
        'stock',
        'stock_alert',
        'supplier_id'
    ];

    protected $casts = [
        'cogs' => 'decimal:0',
        'price_buy' => 'decimal:0',
        'price_buy_unit' => 'decimal:3',
        'price_sell' => 'decimal:0',
        'margin' => 'decimal:0',
        'weight' => 'decimal:2',
        'volume' => 'decimal:2',
        'stock' => 'decimal:2',
        'price_per_unit' => 'decimal:2',
        'total_price' => 'decimal:2',
        'normal' => 'boolean',
        'counter' => 'boolean',
        'netto' => 'boolean',
        'khusus' => 'boolean',
        'obral' => 'boolean'
    ];

    // You can add relationships here
    // public function brand()
    // {
    //     return $this->belongsTo(Brand::class, 'id_brand');
    // }

    // public function category()
    // {
    //     return $this->belongsTo(Category::class, 'id_category');
    // }

    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class, 'purchase_id');
    }

    public function purchaseReturnDetails()
    {
        return $this->hasMany(PurchaseReturnDetails::class, 'purchase_return_id');
    }

    public function incrementStock($receivedQty)
    {
        $this->increment('stock', $receivedQty);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function bomHeaders()
    {
        return $this->hasMany(BomHeader::class, 'product_id');
    }

    public function bomSpk()
    {
        return $this->hasMany(BomSpk::class, 'product_id');
    }

    // Relationship dengan MPS Items
    public function mpsItems()
    {
        return $this->hasMany(MpsItem::class, 'artikel', 'name');
    }

    /**
     * Scope untuk filter produk aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    /**
     * Accessor untuk format nama produk dengan kode artikel
     */
    public function getFullNameAttribute()
    {
        return $this->art ? $this->art . ' - ' . $this->name : $this->name;
    }

    /**
     * Method untuk mendapatkan berat dalam gram
     */
    public function getWeightInGramsAttribute()
    {
        return $this->weight ?? 0;
    }
}
