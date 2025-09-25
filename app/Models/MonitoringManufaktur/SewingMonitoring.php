<?php

namespace App\Models\MonitoringManufaktur;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SewingMonitoring extends Model
{
    use HasFactory;
    protected $table = 't_sewing_monitoring_rekap';
    
    protected $fillable = [
        'tanggal_monitoring',
        'bulan_tahun',
        'periode',
        'saldo_awal_bagus',
        'saldo_awal_bagus_unit',
        'masuk_dari_qc_produksi',
        'masuk_dari_qc_unit',
        'dikerjakan_sewing_produksi',
        'dikerjakan_sewing_unit',
        'sisa_penumpukan_saldo_akhir',
        'sisa_penumpukan_unit',
        'sisa_bagus',
        'sisa_bagus_unit',
        'wudhu',
        'wudhu_unit',
        'bs_sewing',
        'bs_sewing_unit',
        'qc',
        'qc_unit',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_monitoring' => 'date'
    ];

    // Automatically calculate sisa_qty
    public function calculateSisa()
    {
        $this->sisa_bagus = ($this->saldo_awal_bagus + $this->masuk_dari_qc_produksi) - $this->dikerjakan_sewing_produksi - $this->bs_sewing ;
        return $this;
    }

    // Get monitoring data by month and year
    public static function getMonthlyData($month, $year)
    {
        return self::whereYear('tanggal_monitoring', $year)
            ->whereMonth('tanggal_monitoring', $month)
            ->orderBy('tanggal_monitoring')
            ->get();
    }

    public function details()
    {
        return $this->hasMany(SewingMonitoringDetail::class)->orderBy('no_urut');
    }
}
