<?php

namespace App\Models\MonitoringManufaktur;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SewingMonitoringDetail extends Model
{
    use HasFactory;

    protected $table = 't_sewing_monitoring_rekap_details';
    
    protected $fillable = [
        'sewing_monitoring_id',
        'no_urut',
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

    public function monitoring()
    {
        return $this->belongsTo(SewingMonitoring::class, 'sewing_monitoring_id');
    }
}
