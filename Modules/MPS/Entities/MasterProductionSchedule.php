<?php

namespace Modules\MPS\Entities;

use App\Models\Master\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MasterProductionSchedule extends Model
{
    use HasFactory;

    protected $table = 't_mnf_mps';
    protected $primaryKey = 'id';
    public $timestamps = true;

     protected $fillable = [
        'period_month',
        'period_date',
        'status',
        'category',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'period_date' => 'date'
    ];

    // Relationship dengan MPS Items
    public function items()
    {
        return $this->hasMany(MpsItem::class, 'mps_id');
    }

    // Scope untuk filter berdasarkan bulan
    public function scopeByMonth($query, $month)
    {
        return $query->where('period_month', $month);
    }

    // Scope untuk filter berdasarkan status
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Accessor untuk format bulan yang lebih readable
    public function getFormattedPeriodAttribute()
    {
        return \Carbon\Carbon::createFromFormat('Y-m', $this->period_month)->format('F Y');
    }
}
