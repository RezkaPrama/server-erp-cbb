<?php

namespace App\Models\StockBenang;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockBenangOdbHeader extends Model
{
    use HasFactory;

    protected $table = 'r_stock_benang_odb_headers';
    
    protected $fillable = [
        'tanggal_laporan',
        'status',
        'created_by',
        'finalized_at',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_laporan' => 'date',
        'finalized_at' => 'datetime',
    ];

    public function details()
    {
        return $this->hasMany(StockBenangOdbDetail::class, 'header_id');
    }

    public function scopeByDate($query, $date)
    {
        return $query->where('tanggal_laporan', $date);
    }

    public function scopeFinal($query)
    {
        return $query->where('status', 'final');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function finalize()
    {
        $this->update([
            'status' => 'final',
            'finalized_at' => now()
        ]);
    }
}
