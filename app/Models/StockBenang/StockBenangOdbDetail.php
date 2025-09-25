<?php

namespace App\Models\StockBenang;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockBenangOdbDetail extends Model
{
    use HasFactory;

    protected $table = 'r_stock_benang_odb_details';

    protected $fillable = [
        'header_id',
        'master_benang_id',
        'stok_awal_cones',
        'stok_awal_kg',
        'masuk_supplier_cones',
        'masuk_supplier_kg',
        'pengeluaran_cones',
        'pengeluaran_kg',
        'stok_akhir_cones',
        'stok_akhir_kg',
        'retur_gudang_induk_cones',
        'retur_gudang_induk_kg'
    ];

    protected $casts = [
        'stok_awal_kg' => 'decimal:2',
        'masuk_supplier_kg' => 'decimal:2',
        'pengeluaran_kg' => 'decimal:2',
        'stok_akhir_kg' => 'decimal:2',
    ];

    public function header()
    {
        return $this->belongsTo(StockBenangOdbHeader::class, 'header_id');
    }

    // Model StockBenangOdbDetail
    public function masterBenangOdb()
    {
        return $this->belongsTo(MasterBenangOdb::class, 'master_benang_id');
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
