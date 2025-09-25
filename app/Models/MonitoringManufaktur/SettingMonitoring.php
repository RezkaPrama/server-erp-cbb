<?php

namespace App\Models\MonitoringManufaktur;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingMonitoring extends Model
{
    use HasFactory;

    protected $table = 't_setting_monitoring_rekap';

    protected $fillable = [
        'tanggal_monitoring',
        'bulan_tahun',
        'saldo_awal_dz',
        'masuk_dari_sewing_dz',
        'dikerjakan_setting_dz',
        'sisa_penumpukan_saldo_akhir_dz',
        'bs',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_monitoring' => 'date',
        'saldo_awal_dz' => 'decimal:2',
        'masuk_dari_sewing_dz' => 'decimal:2',
        'dikerjakan_setting_dz' => 'decimal:2',
        'sisa_penumpukan_saldo_akhir_dz' => 'decimal:2',
        'bs' => 'integer',
    ];

    // Automatically calculate sisa_qty
    public function calculateSisa()
    {
        $this->sisa_qty = ($this->saldo_awal_dz) - $this->dikerjakan_setting_dz - $this->bs;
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
}
