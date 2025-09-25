<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\StockOpname\Entities\MonitoringLipatan;
use Modules\StockOpname\Entities\MonitoringPacking;
use Modules\StockOpname\Entities\MonitoringQc;
use Modules\StockOpname\Entities\MonitoringSetting;
use Modules\StockOpname\Entities\MonitoringSewing;

class Warehouse extends Model
{
    use HasFactory;

    protected $table = 'm_warehouse';
    protected $primaryKey = 'id_warehouse';
    public $timestamps = true;

    protected $fillable = [
        'code',
        'name',
        'address',
        'phone',
        'latitude',
        'longitude',
        'status',
        'warehouse_produksi',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function stockCurrent()
    {
        return $this->hasMany(InventoryStockCurrent::class, 'id_warehouse');
    }

    public function monitoringQc()
    {
        return $this->hasMany(MonitoringQc::class, 'id_warehouse');
    }
    
    public function monitoringSewing()
    {
        return $this->hasMany(MonitoringSewing::class, 'id_warehouse');
    }

    public function monitoringSetting()
    {
        return $this->hasMany(MonitoringSetting::class, 'id_warehouse');
    }

    public function monitoringLipatan()
    {
        return $this->hasMany(MonitoringLipatan::class, 'id_warehouse');
    }

    public function monitoringPacking()
    {
        return $this->hasMany(MonitoringPacking::class, 'id_warehouse');
    }
}
