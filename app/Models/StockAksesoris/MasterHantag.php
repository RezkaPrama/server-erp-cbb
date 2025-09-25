<?php

namespace App\Models\StockAksesoris;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterHantag extends Model
{
    use HasFactory;
    
    protected $table = 'm_hantag';

    protected $fillable = [
        'brand',
        'jenis_hangtag',
        'kode',
        'isi_per_gepok',
        'min_stock',
        'keterangan',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'isi_per_gepok' => 'integer',
        'min_stock' => 'integer'
    ];

    public function stockDetails(): HasMany
    {
        return $this->hasMany(StockHangtagDetail::class, 'master_hangtag_id');
    }

    // Scope untuk data aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Accessor untuk nama lengkap
    public function getFullNameAttribute()
    {
        return $this->brand ? $this->brand . ' - ' . $this->jenis_hangtag : $this->jenis_hangtag;
    }

    // Method untuk mendapatkan stock terbaru
    public function getLatestStock($beforeDate = null)
    {
        $query = $this->stockDetails()
            ->whereHas('header', function ($q) use ($beforeDate) {
                $q->where('status', 'final');
                if ($beforeDate) {
                    $q->where('tanggal_laporan', '<', $beforeDate);
                }
            })
            ->with('header')
            ->orderByDesc(function ($query) {
                $query->select('tanggal_laporan')
                    ->from('r_stock_hangtag_headers')
                    ->whereColumn('id', 'header_id');
            });

        return $query->first();
    }
}
