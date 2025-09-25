<?php

namespace App\Models\StockAksesoris;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockPlastikDetail extends Model
{
    use HasFactory;

    protected $table = 'r_stock_plastik_details';
    
    protected $fillable = [
        'header_id',
        'master_plastik_id',
        'stok_awal_cones',
        'stok_awal_kg',
        'masuk_supplier_cones',
        'masuk_supplier_kg',
        'pengeluaran_cones',
        'pengeluaran_kg',
        'stok_akhir_cones',        
        'keterangan',
        'stok_akhir_kg'
    ];

    protected $casts = [
        'stok_awal_kg' => 'decimal:2',
        'masuk_supplier_kg' => 'decimal:2',
        'pengeluaran_kg' => 'decimal:2',
        'stok_akhir_kg' => 'decimal:2',
    ];

    public function header()
    {
        return $this->belongsTo(StockPlastikHeader::class, 'header_id');
    }

    public function masterPlastik()
    {
        return $this->belongsTo(MasterPlastik::class);
    }

    // Calculate stock akhir automatically
    public function calculateStockAkhir()
    {
        $this->stok_akhir_cones = $this->stok_awal_cones + $this->masuk_supplier_cones - $this->pengeluaran_cones;
        $this->stok_akhir_kg = $this->stok_awal_kg + $this->masuk_supplier_kg - $this->pengeluaran_kg;
    }

    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($model) {
            $model->calculateStockAkhir();
        });
    }
}
