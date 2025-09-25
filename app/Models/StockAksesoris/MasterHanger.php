<?php

namespace App\Models\StockAksesoris;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterHanger extends Model
{
    use HasFactory;

    protected $table = 'm_hanger';
    
    protected $fillable = [
        'jenis_hanger',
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
        return $this->hasMany(StockHangerDetail::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->jenis_hanger} - {$this->warna} - {$this->supplier}";
    }
}
