<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\WorkOrders\Entities\WorkOrder;

class QcMonitoringRekap extends Model
{
    use HasFactory;
    protected $table = 't_qc_monitoring_rekap';

    protected $fillable = [
        'tanggal_monitoring',
        'bulan_tahun',
        'work_order_id',
        'work_order_code',
        'knit_qty',
        'saldo_awal',
        'masuk_qty',
        'proses_qty',
        'sisa_qty',
        'dz_qty',
        'keterangan',
        'pic_qc',
        'shift',
        'bs_a_qty',
        'bs_b_qty',
        'bs_c_qty',
        'majun_gram'
    ];

    protected $casts = [
        'tanggal_monitoring' => 'date',
        'knit_qty' => 'decimal:2',
        'saldo_awal' => 'decimal:2',
        'masuk_qty' => 'decimal:2',
        'proses_qty' => 'decimal:2',
        'sisa_qty' => 'decimal:2',
        'dz_qty' => 'decimal:2'
    ];

    // Relationship dengan work order
    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }

    // Automatically calculate sisa_qty
    public function calculateSisa()
    {
        $this->sisa_qty = ($this->saldo_awal + $this->masuk_qty) - $this->proses_qty - $this->bs_a_qty;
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

    // Get daily summary
    public static function getDailySummary($date)
    {
        return self::where('tanggal_monitoring', $date)
            ->with('workOrder')
            ->orderBy('work_order_code')
            ->get();
    }
}
