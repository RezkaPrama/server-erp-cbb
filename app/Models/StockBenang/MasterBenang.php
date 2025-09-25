<?php

namespace App\Models\StockBenang;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterBenang extends Model
{
    use HasFactory;

    protected $table = 'm_benang';
    
    protected $fillable = [
        'jenis_benang',
        'warna',
        'min_stock',
        'supplier',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function stockDetails()
    {
        return $this->hasMany(StockBenangDetail::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->jenis_benang} - {$this->warna} - {$this->supplier}";
    }
}
