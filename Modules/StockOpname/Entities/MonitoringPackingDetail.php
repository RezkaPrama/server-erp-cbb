<?php

namespace Modules\StockOpname\Entities;

use App\Models\Master\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MonitoringPackingDetail extends Model
{
    use HasFactory;

    protected $table = 't_mnf_monitoring_packing_detail';
    protected $primaryKey = 'id_opname_detail';
    public $timestamps = false;

    protected $fillable = [
        'id_opname',
        'id_product',
        'product_name',
        'barcode',
        'saldo_awal_dz',
        'saldo_awal_psg',
        'masuk_dz',
        'masuk_psg',
        'proses_bagus_dz',
        'proses_bagus_psg',
        'proses_sp_dz',
        'proses_sp_psg',
        'saldo_akhir_dz',
        'saldo_akhir_psg',
        'bs_dz',
        'bs_psg',
        'sisa_bagus_dz',
        'sisa_bagus_psg',
        'wip_status',
        'qc_date',
        'qc_by'
    ];

    protected $casts = [
        'saldo_awal_dz' => 'decimal:2',
        'saldo_awal_psg' => 'decimal:2',
        'masuk_dz' => 'decimal:2',
        'masuk_psg' => 'decimal:2',
        'proses_bagus_dz' => 'decimal:2',
        'proses_bagus_psg' => 'decimal:2',
        'proses_sp_dz' => 'decimal:2',
        'proses_sp_psg' => 'decimal:2',
        'saldo_akhir_dz' => 'decimal:2',
        'saldo_akhir_psg' => 'decimal:2',
        'bs_dz' => 'decimal:2',
        'bs_psg' => 'decimal:2',
        'sisa_bagus_dz' => 'decimal:2',
        'sisa_bagus_psg' => 'decimal:2',
        'qc_date' => 'date'
    ];

    protected $attributes = [
        'saldo_awal_dz' => 0.00,
        'saldo_awal_psg' => 0.00,
        'masuk_dz' => 0.00,
        'masuk_psg' => 0.00,
        'proses_bagus_dz' => 0.00,
        'proses_bagus_psg' => 0.00,
        'proses_sp_dz' => 0.00,
        'proses_sp_psg' => 0.00,
        'saldo_akhir_dz' => 0.00,
        'saldo_akhir_psg' => 0.00,
        'bs_dz' => 0.00,
        'bs_psg' => 0.00,
        'sisa_bagus_dz' => 0.00,
        'sisa_bagus_psg' => 0.00,
        'wip_status' => 'WIP'
    ];

    // Relasi ke monitoring QC header
    public function monitoringPacking()
    {
        return $this->belongsTo(MonitoringPacking::class, 'id_opname', 'id_opname');
    }

    // Relasi ke product (jika ada model Product)
    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }

    // Scope untuk filter berdasarkan status WIP
    public function scopeByWipStatus($query, $status)
    {
        return $query->where('wip_status', $status);
    }

    // Scope untuk filter berdasarkan tanggal QC
    public function scopeByQcDate($query, $date)
    {
        return $query->where('qc_date', $date);
    }

    // Accessor untuk mendapatkan total saldo awal
    public function getTotalSaldoAwalAttribute()
    {
        return $this->saldo_awal_dz + $this->saldo_awal_psg;
    }

    // Accessor untuk mendapatkan total masuk
    public function getTotalMasukAttribute()
    {
        return $this->masuk_dz + $this->masuk_psg;
    }

    // Accessor untuk mendapatkan total proses bagus
    public function getTotalProsesBagusAttribute()
    {
        return $this->proses_bagus_dz + $this->proses_bagus_psg;
    }

    // Accessor untuk mendapatkan total proses SP
    public function getTotalProsesSpAttribute()
    {
        return $this->proses_sp_dz + $this->proses_sp_psg;
    }

    // Accessor untuk mendapatkan total saldo akhir
    public function getTotalSaldoAkhirAttribute()
    {
        return $this->saldo_akhir_dz + $this->saldo_akhir_psg;
    }

    // Accessor untuk mendapatkan total BS
    public function getTotalBsAttribute()
    {
        return $this->bs_dz + $this->bs_psg;
    }

    // Accessor untuk mendapatkan total sisa bagus
    public function getTotalSisaBagusAttribute()
    {
        return $this->sisa_bagus_dz + $this->sisa_bagus_psg;
    }

    // Accessor untuk mendapatkan status WIP dalam format yang lebih readable
    public function getWipStatusLabelAttribute()
    {
        $labels = [
            'WIP' => 'Work In Progress',
            'COMPLETED' => 'Selesai',
            'REJECTED' => 'Ditolak'
        ];

        return $labels[$this->wip_status] ?? $this->wip_status;
    }
}
