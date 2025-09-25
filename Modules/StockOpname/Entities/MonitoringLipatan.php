<?php

namespace Modules\StockOpname\Entities;

use App\Models\Master\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MonitoringLipatan extends Model
{
    use HasFactory;

    protected $table = 't_mnf_monitoring_lipatan';
    protected $primaryKey = 'id_opname';
    public $timestamps = false; // Karena menggunakan created_at custom tanpa updated_at

    protected $fillable = [
        'no_monitoring',
        'id_warehouse',
        'tanggal_monitoring',
        'status',
        'created_by',
        'created_at'
    ];

    protected $casts = [
        'tanggal_monitoring' => 'date',
        'created_at' => 'datetime'
    ];

    protected $attributes = [
        'status' => 'Draft'
    ];

    // Relasi ke detail monitoring QC
    public function details()
    {
        return $this->hasMany(MonitoringLipatanDetail::class, 'id_opname', 'id_opname');
    }

    // Relasi ke warehouse (jika ada model Warehouse)
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'id_warehouse', 'id_warehouse');
    }

    // Scope untuk filter berdasarkan status
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Scope untuk filter berdasarkan tanggal
    public function scopeByDate($query, $date)
    {
        return $query->where('tanggal_monitoring', $date);
    }

    // Accessor untuk mendapatkan status dalam format yang lebih readable
    public function getStatusLabelAttribute()
    {
        $labels = [
            'Draft' => 'Draft',
            'Completed' => 'Selesai',
            'Verified' => 'Diverifikasi'
        ];

        return $labels[$this->status] ?? $this->status;
    }
}
