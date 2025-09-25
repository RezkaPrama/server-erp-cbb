<?php

namespace App\Models\BomHeaders;

use App\Models\BomItems\m_bom_items;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_bom_headers extends Model
{
    use HasFactory;
    protected $table = 'm_bom_headers';
    protected $fillable = [
        'product_id',
        'bahan_benang',
        'size',
        'silinder',
        'brand',
        'berat_acuan',
        'benang_1',
        'benang_2',
        'benang_3',
        'supplier_benang_1',
        'supplier_benang_2',
        'supplier_benang_3',
        'total_production_cost',
        'marketing_cost',
        'hpp',
        'bs_5',
        'bs_3',
        'bs_2',
        'hpp_without_bs',
        'selling_price',
        'barcode_pricing',
        'barcode_pricing_70',
        'price_pcs',
        'profit_margin',
    ];

    public function bomItems()
    {
        return $this->hasMany(m_bom_items::class, 'bom_id', 'id');
    }
}
