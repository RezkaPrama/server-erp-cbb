<?php

namespace App\Models\StockAksesoris;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockHangtagHeader extends Model
{
    use HasFactory;

    protected $table = 'r_stock_hangtag_headers';

    protected $fillable = [
        'tanggal_laporan',
        'status',
        'created_by',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_laporan' => 'date'
    ];

    public function details(): HasMany
    {
        return $this->hasMany(StockHangtagDetail::class, 'header_id');
    }

    // Scope untuk status final
    public function scopeFinal($query)
    {
        return $query->where('status', 'final');
    }

    // Scope untuk status draft
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    // Method untuk finalize laporan
    public function finalize()
    {
        $this->status = 'final';
        $this->save();
    }

    // Check apakah laporan bisa diedit
    public function isEditable()
    {
        return $this->status !== 'draft';
    }

    // Get formatted date
    public function getFormattedDateAttribute()
    {
        return $this->tanggal_laporan->format('d/m/Y');
    }

    // Get status badge class
    public function getStatusBadgeClassAttribute()
    {
        return $this->status === 'final' ? 'badge-success' : 'badge-warning';
    }
}
