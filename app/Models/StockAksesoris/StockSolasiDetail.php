<?php

namespace App\Models\StockAksesoris;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockSolasiDetail extends Model
{
    use HasFactory;

    protected $table = 'r_stock_solasi_details';

    protected $fillable = [
        'header_id',
        'master_solasi_id',
        'stok_awal_gepok',
        'stok_akhir_gepok',
        'masuk_gepok',
        'keluar_gepok',
        'kumulatif_masuk',  // tambah ini
        'kumulatif_keluar'  // tambah ini
    ];

    protected $casts = [
        'stok_awal_gepok' => 'integer',
        'masuk_gepok' => 'integer',
        'keluar_gepok' => 'integer'
    ];

    // Computed attributes (akan dihitung di database)
    protected $appends = ['stok_akhir_gepok', 'stok_akhir_jumlah'];

    public function header(): BelongsTo
    {
        return $this->belongsTo(StockSolasiHeader::class, 'header_id');
    }

    public function MasterSolasi(): BelongsTo
    {
        return $this->belongsTo(MasterSolasi::class, 'master_solasi_id');
    }

    // Accessor untuk stock akhir gepok
    public function getStokAkhirGepokAttribute()
    {
        return $this->stok_awal_gepok + $this->masuk_gepok - $this->keluar_gepok;
    }

    // Accessor untuk stock akhir jumlah
    public function getStokAkhirJumlahAttribute()
    {
        $stokAkhirGepok = $this->getStokAkhirGepokAttribute();
        $isiPerGepok = $this->MasterHantag->isi_per_gepok ?? 1;

        return $stokAkhirGepok * $isiPerGepok;
    }

    // Check apakah stock akhir minus
    public function isStockNegative()
    {
        return $this->getStokAkhirGepokAttribute() < 0;
    }

    // Check apakah stock di bawah minimum
    public function isBelowMinStock()
    {
        if (!$this->MasterHantag || $this->MasterHantag->min_stock <= 0) {
            return false;
        }

        return $this->getStokAkhirGepokAttribute() <= $this->MasterHantag->min_stock;
    }

    // Format untuk display
    public function getFormattedStokAkhirAttribute()
    {
        $gepok = $this->getStokAkhirGepokAttribute();
        $jumlah = $this->getStokAkhirJumlahAttribute();

        return number_format($gepok) . ' gepok (' . number_format($jumlah) . ' pcs)';
    }
}
