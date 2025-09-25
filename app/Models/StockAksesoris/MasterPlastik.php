<?php

namespace App\Models\StockAksesoris;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterPlastik extends Model
{
    use HasFactory;

    protected $table = 'm_plastik';
    
    protected $fillable = [
        'jenis_plastik',
        'warna',
        'ukuran',
        'min_stock',
        'supplier',
        'keterangan',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function stockDetails()
    {
        return $this->hasMany(StockPlastikDetail::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->jenis_plastik} - {$this->warna} - {$this->supplier}";
    }
}
