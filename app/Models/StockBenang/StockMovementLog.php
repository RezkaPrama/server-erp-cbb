<?php

namespace App\Models\StockBenang;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovementLog extends Model
{
    use HasFactory;

    protected $table = 'r_stock_movement_logs';
    
    protected $fillable = [
        'stock_benang_detail_id',
        'movement_type',
        'cones',
        'kg',
        'keterangan',
        'created_by'
    ];

    protected $casts = [
        'kg' => 'decimal:2',
    ];

    public function stockDetail()
    {
        return $this->belongsTo(StockBenangDetail::class, 'stock_benang_detail_id');
    }
}
