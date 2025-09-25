<?php

namespace Modules\MPS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class yarn_min_stocks extends Model
{
    use HasFactory;

    protected $table = 'm_yarn_min_stocks';
    
    protected $fillable = [
        'name',
        'color',
        'min_stock',
        'stock_supplier',
        'stock_gudang_induk',
        'is_active',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'min_stock' => 'decimal:2',
        'stock_supplier' => 'decimal:2',
        'stock_gudang_induk' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Get minimum stock by yarn type
    public static function getMinStock($yarnType)
    {
        $record = self::where('name', $yarnType)
                     ->where('is_active', true)
                     ->first();
        
        return $record ? $record->min_stock : 0;
    }

    // Get all active yarn min stocks as key-value array
    public static function getAllMinStocks()
    {
        return self::where('is_active', true)
                  ->pluck('min_stock', 'name')
                  ->toArray();
    }

    // Update or create minimum stock
    public static function updateMinStock($yarnType, $minStock, $userId = null)
    {
        return self::updateOrCreate(
            ['name' => $yarnType],
            [
                'min_stock' => $minStock,
                'is_active' => true,
                'updated_by' => $userId
            ]
        );
    }
}
